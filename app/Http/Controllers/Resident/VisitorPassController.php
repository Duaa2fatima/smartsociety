<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\VisitorPass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitorPassController extends Controller
{
    /**
     * Display Resident's Visitor Passes
     */
    public function index(): View
    {
        $user = auth()->user();

        $activePasses = VisitorPass::where('resident_id', $user->id)
            ->whereIn('status', ['approved', 'checked_in'])
            ->latest()
            ->get();

        $pastPasses = VisitorPass::where('resident_id', $user->id)
            ->whereIn('status', ['checked_out', 'expired', 'cancelled'])
            ->latest()
            ->paginate(10);

        return view('resident.passes.index', compact('activePasses', 'pastPasses'));
    }

    /**
     * Show Pass Generator Form
     */
    public function create(): View
    {
        $user = auth()->user();

        return view('resident.passes.create', compact('user'));
    }

    /**
     * Store new Pre-approved Digital QR Gate Pass
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'visitor_name' => ['required', 'string', 'max:255'],
            'visitor_phone' => ['nullable', 'string', 'max:50'],
            'visitor_type' => ['required', 'in:guest,delivery,cab,service_technician,other'],
            'company_name' => ['nullable', 'string', 'max:100'],
            'vehicle_number' => ['nullable', 'string', 'max:50'],
            'valid_from' => ['required', 'date'],
            'valid_to' => ['required', 'date', 'after:valid_from'],
            'notes' => ['nullable', 'string'],
        ]);

        // Generate unique 6-digit numeric PIN
        do {
            $passCode = (string) rand(100000, 999999);
        } while (VisitorPass::where('pass_code', $passCode)->exists());

        $pass = VisitorPass::create([
            'pass_code' => $passCode,
            'resident_id' => $user->id,
            'flat_id' => $user->flat_id,
            'visitor_name' => $validated['visitor_name'],
            'visitor_phone' => $validated['visitor_phone'],
            'visitor_type' => $validated['visitor_type'],
            'company_name' => $validated['company_name'],
            'vehicle_number' => $validated['vehicle_number'] ? strtoupper($validated['vehicle_number']) : null,
            'valid_from' => $validated['valid_from'],
            'valid_to' => $validated['valid_to'],
            'pass_type' => 'single_entry',
            'status' => 'approved',
            'notes' => $validated['notes'],
        ]);

        AuditLog::log('generate_gate_pass', 'security', $pass->id, "Pass #{$pass->pass_code} generated for {$pass->visitor_name} to Flat {$user->flat?->flat_number}");

        return redirect()->route('resident.passes.show', $pass)
            ->with('success', "Digital Gate Pass generated successfully! Pass Code: {$pass->pass_code}");
    }

    /**
     * Display Digital Gate Pass & QR Code Card
     */
    public function show(VisitorPass $pass): View
    {
        $user = auth()->user();
        if ($pass->resident_id !== $user->id && ! $user->isAdmin() && ! $user->isSecurity()) {
            abort(403);
        }

        $pass->load(['flat', 'resident', 'securityGuard']);

        return view('resident.passes.show', compact('pass'));
    }

    /**
     * Cancel an active pass
     */
    public function cancel(VisitorPass $pass): RedirectResponse
    {
        $user = auth()->user();
        if ($pass->resident_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        $pass->update(['status' => 'cancelled']);

        AuditLog::log('cancel_gate_pass', 'security', $pass->id, "Pass #{$pass->pass_code} cancelled by {$user->name}");

        return back()->with('info', "Pass #{$pass->pass_code} has been cancelled.");
    }
}
