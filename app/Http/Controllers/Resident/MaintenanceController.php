<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MaintenanceInvoice;
use App\Models\PaymentTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    /**
     * Display Resident Maintenance Invoices & History
     */
    public function index(): View
    {
        $user = auth()->user();
        $flat = $user->flat;

        $invoices = MaintenanceInvoice::where('flat_id', $flat?->id)
            ->latest()
            ->paginate(10);

        $totalPaid = MaintenanceInvoice::where('flat_id', $flat?->id)
            ->where('status', 'paid')
            ->sum('total_amount');

        $totalDue = MaintenanceInvoice::where('flat_id', $flat?->id)
            ->where('status', '!=', 'paid')
            ->sum('total_amount');

        return view('resident.invoices.index', compact('invoices', 'flat', 'totalPaid', 'totalDue'));
    }

    /**
     * Display Itemized Breakdown & Invoice Detail
     */
    public function show(MaintenanceInvoice $invoice): View
    {
        $user = auth()->user();
        if ($invoice->flat_id !== $user->flat_id && ! $user->isAdmin()) {
            abort(403);
        }

        $invoice->load(['flat', 'user', 'transactions']);

        return view('resident.invoices.show', compact('invoice'));
    }

    /**
     * Simulate Digital Gateway Payment (Card / UPI / NetBanking)
     */
    public function simulatePayment(Request $request, MaintenanceInvoice $invoice): RedirectResponse
    {
        $user = auth()->user();
        if ($invoice->flat_id !== $user->flat_id && ! $user->isAdmin()) {
            abort(403);
        }

        if ($invoice->status === 'paid') {
            return back()->with('info', 'This invoice has already been paid.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:card,upi,netbanking'],
            'card_number' => ['nullable', 'string'],
            'upi_id' => ['nullable', 'string'],
        ]);

        $txnId = 'TXN-'.strtoupper(uniqid()).rand(100, 999);

        // Record payment transaction
        PaymentTransaction::create([
            'maintenance_invoice_id' => $invoice->id,
            'user_id' => $user->id,
            'transaction_id' => $txnId,
            'amount' => $invoice->total_amount,
            'payment_method' => $validated['payment_method'],
            'status' => 'success',
            'gateway_response' => [
                'auth_code' => 'AUTH'.rand(10000, 99999),
                'gateway' => 'SmartSociety InstantPay Simulator',
                'timestamp' => now()->toIso8601String(),
            ],
        ]);

        // Update invoice
        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $validated['payment_method'],
            'transaction_reference' => $txnId,
        ]);

        AuditLog::log('simulate_payment', 'billing', $invoice->id, "Payment of \${$invoice->total_amount} processed via {$validated['payment_method']} for {$invoice->invoice_number}");

        return redirect()->route('resident.invoices.show', $invoice)
            ->with('success', "Payment successful! Transaction Reference: {$txnId}. Digital receipt generated.");
    }

    /**
     * Printable PDF / Web Receipt View
     */
    public function receipt(MaintenanceInvoice $invoice): View
    {
        $user = auth()->user();
        if ($invoice->flat_id !== $user->flat_id && ! $user->isAdmin()) {
            abort(403);
        }

        $invoice->load(['flat', 'user']);

        return view('resident.invoices.receipt', compact('invoice'));
    }
}
