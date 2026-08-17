<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Flat;
use App\Models\VisitorLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitorLogController extends Controller
{
    /**
     * Walk-in Visitor Quick Registration Form
     */
    public function walkin(): View
    {
        $flats = Flat::orderBy('block')->orderBy('flat_number')->get();

        return view('security.walkin', compact('flats'));
    }

    /**
     * Store walk-in visitor entry
     */
    public function storeWalkin(Request $request): RedirectResponse
    {
        $guard = auth()->user();

        $validated = $request->validate([
            'visitor_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'visitor_type' => ['required', 'in:guest,delivery,cab,vendor,service,walkin'],
            'company' => ['nullable', 'string', 'max:100'],
            'vehicle_number' => ['nullable', 'string', 'max:50'],
            'flat_id' => ['required', 'exists:flats,id'],
            'purpose' => ['nullable', 'string', 'max:255'],
            'gate_name' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('visitor_photos', 'public');
        }

        $flat = Flat::findOrFail($validated['flat_id']);

        $log = VisitorLog::create([
            'visitor_name' => $validated['visitor_name'],
            'phone' => $validated['phone'],
            'visitor_type' => $validated['visitor_type'],
            'company' => $validated['company'],
            'vehicle_number' => $validated['vehicle_number'] ? strtoupper($validated['vehicle_number']) : null,
            'flat_id' => $validated['flat_id'],
            'security_guard_id' => $guard->id,
            'entry_time' => now(),
            'status' => 'inside',
            'photo_path' => $photoPath,
            'purpose' => $validated['purpose'] ?? 'General Visit',
            'gate_name' => $validated['gate_name'],
        ]);

        AuditLog::log('walkin_entry', 'security', $log->id, "Walk-in visitor {$log->visitor_name} logged to Flat {$flat->flat_number} by Guard {$guard->name}");

        return redirect()->route('security.logs')
            ->with('success', "WALK-IN RECORDED: {$log->visitor_name} checked in to Flat {$flat->flat_number}.");
    }

    /**
     * Real-time Gate Logs Archive
     */
    public function logs(Request $request): View
    {
        $query = VisitorLog::with(['flat.residents', 'securityGuard', 'pass']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('visitor_type', $request->type);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('visitor_name', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%")
                    ->orWhere('vehicle_number', 'like', "%{$s}%")
                    ->orWhere('company', 'like', "%{$s}%")
                    ->orWhereHas('flat', function ($fq) use ($s) {
                        $fq->where('flat_number', 'like', "%{$s}%");
                    });
            });
        }

        $logs = $query->latest()->paginate(15);

        return view('security.logs', compact('logs'));
    }

    /**
     * Overstay & Extended Stay Alerts
     */
    public function overstayAlerts(): View
    {
        // Mark any visitors who entered > 45 minutes ago and are still 'inside' as overstay
        VisitorLog::where('status', 'inside')
            ->where('entry_time', '<', now()->subMinutes(45))
            ->update(['status' => 'overstay']);

        $alerts = VisitorLog::with(['flat.residents', 'securityGuard', 'pass'])
            ->where('status', 'overstay')
            ->orderBy('entry_time')
            ->get();

        return view('security.overstay', compact('alerts'));
    }
}
