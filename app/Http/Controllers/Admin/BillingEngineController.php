<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Flat;
use App\Models\MaintenanceInvoice;
use App\Models\PaymentTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingEngineController extends Controller
{
    /**
     * Billing Engine Dashboard & Invoices Index
     */
    public function index(Request $request): View
    {
        $query = MaintenanceInvoice::with(['flat', 'user']);

        if ($request->filled('month')) {
            $query->where('billing_month', $request->month);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('invoice_number', 'like', "%{$s}%")
                    ->orWhereHas('flat', function ($fq) use ($s) {
                        $fq->where('flat_number', 'like', "%{$s}%");
                    })
                    ->orWhereHas('user', function ($uq) use ($s) {
                        $uq->where('name', 'like', "%{$s}%");
                    });
            });
        }

        $invoices = $query->latest()->paginate(15);

        // Billing Analytics
        $totalBilled = MaintenanceInvoice::sum('total_amount');
        $totalCollected = MaintenanceInvoice::where('status', 'paid')->sum('total_amount');
        $totalUnpaid = MaintenanceInvoice::where('status', '!=', 'paid')->sum('total_amount');
        $overdueCount = MaintenanceInvoice::where('status', 'overdue')->count();

        $availableMonths = MaintenanceInvoice::select('billing_month')->distinct()->orderByDesc('billing_month')->pluck('billing_month');

        return view('admin.billing.index', compact(
            'invoices',
            'totalBilled',
            'totalCollected',
            'totalUnpaid',
            'overdueCount',
            'availableMonths'
        ));
    }

    /**
     * Bulk Batch Generate Monthly Invoices for All Flats
     */
    public function generateMonthly(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'billing_month' => ['required', 'string', 'regex:/^\d{4}-\d{2}$/'], // e.g. 2026-09
            'base_maintenance' => ['required', 'numeric', 'min:0'],
            'water_charges' => ['required', 'numeric', 'min:0'],
            'security_charges' => ['required', 'numeric', 'min:0'],
            'sinking_fund' => ['required', 'numeric', 'min:0'],
            'due_date' => ['required', 'date'],
        ]);

        $flats = Flat::all();
        $generatedCount = 0;
        $skippedCount = 0;

        foreach ($flats as $flat) {
            // Check if invoice already exists for this flat and month
            $exists = MaintenanceInvoice::where('flat_id', $flat->id)
                ->where('billing_month', $validated['billing_month'])
                ->exists();

            if ($exists) {
                $skippedCount++;

                continue;
            }

            // Calculate multiplier based on square feet or flat type if desired
            $sqftMultiplier = max(1.0, $flat->square_feet / 1200);
            $base = round($validated['base_maintenance'] * $sqftMultiplier, 2);
            $water = $validated['water_charges'];
            $sec = $validated['security_charges'];
            $sinking = $validated['sinking_fund'];
            $total = $base + $water + $sec + $sinking;

            $monthClean = str_replace('-', '', $validated['billing_month']);
            $flatNumClean = str_replace(['-', ' '], '', $flat->flat_number);
            $invNumber = "INV-{$monthClean}-{$flatNumClean}";

            $resident = $flat->residents->first();

            MaintenanceInvoice::create([
                'invoice_number' => $invNumber,
                'flat_id' => $flat->id,
                'user_id' => $resident?->id,
                'billing_month' => $validated['billing_month'],
                'base_maintenance' => $base,
                'water_charges' => $water,
                'security_charges' => $sec,
                'sinking_fund' => $sinking,
                'repair_charges' => 0.00,
                'penalty_amount' => 0.00,
                'total_amount' => $total,
                'due_date' => $validated['due_date'],
                'status' => 'unpaid',
                'notes' => "Monthly society maintenance bill for {$validated['billing_month']}.",
            ]);

            $generatedCount++;
        }

        AuditLog::log('batch_billing', 'billing', null, "Batch generated {$generatedCount} invoices for {$validated['billing_month']} (Skipped: {$skippedCount})");

        return back()->with('success', "Generated {$generatedCount} monthly invoices for {$validated['billing_month']}. ({$skippedCount} existing invoices skipped).");
    }

    /**
     * Record Offline / Manual Payment
     */
    public function recordPayment(Request $request, MaintenanceInvoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'in:cash,cheque,bank_transfer,pos'],
            'transaction_reference' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $validated['payment_method'],
            'transaction_reference' => $validated['transaction_reference'],
            'notes' => ($invoice->notes ? $invoice->notes."\n" : '').'Recorded by Admin: '.$validated['notes'],
        ]);

        PaymentTransaction::create([
            'maintenance_invoice_id' => $invoice->id,
            'user_id' => $invoice->user_id ?? auth()->id(),
            'transaction_id' => $validated['transaction_reference'],
            'amount' => $invoice->total_amount,
            'payment_method' => $validated['payment_method'],
            'status' => 'success',
            'gateway_response' => ['recorded_by' => auth()->user()->name, 'mode' => 'manual_admin'],
        ]);

        AuditLog::log('record_payment', 'billing', $invoice->id, "Manual payment recorded for Invoice {$invoice->invoice_number}");

        return back()->with('success', "Payment recorded successfully for Invoice {$invoice->invoice_number}.");
    }

    /**
     * Apply Overdue Late Fee Penalties
     */
    public function applyPenalties(Request $request): RedirectResponse
    {
        $penaltyPercentage = (float) $request->input('penalty_percentage', 5.0); // 5% default

        $overdueInvoices = MaintenanceInvoice::where('status', 'unpaid')
            ->where('due_date', '<', now()->toDateString())
            ->get();

        $updatedCount = 0;
        foreach ($overdueInvoices as $inv) {
            $penalty = round(($inv->total_amount * $penaltyPercentage) / 100, 2);
            $inv->penalty_amount += $penalty;
            $inv->total_amount += $penalty;
            $inv->status = 'overdue';
            $inv->save();
            $updatedCount++;
        }

        AuditLog::log('apply_penalties', 'billing', null, "Applied {$penaltyPercentage}% penalty on {$updatedCount} overdue invoices.");

        return back()->with('success', "Applied {$penaltyPercentage}% late penalty to {$updatedCount} overdue invoices.");
    }
}
