<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\EmergencyAlert;
use App\Models\Flat;
use App\Models\VisitorLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GateTerminalController extends Controller
{
    /**
     * Mobile/Tablet-First Security Gate Terminal
     */
    public function terminal(): View
    {
        $activeVisitorsCount = VisitorLog::whereIn('status', ['inside', 'overstay'])->count();
        $overstayAlerts = VisitorLog::with('flat')->where('status', 'overstay')->orWhere(function ($q) {
            $q->where('status', 'inside')->where('entry_time', '<', now()->subMinutes(45));
        })->get();

        $todayEntriesCount = VisitorLog::whereDate('entry_time', now()->toDateString())->count();
        $recentGateLogs = VisitorLog::with(['flat', 'pass'])->latest()->take(8)->get();

        $flats = Flat::orderBy('block')->orderBy('flat_number')->get();
        $activeEmergency = EmergencyAlert::where('status', 'active')->latest()->first();

        return view('security.terminal', compact(
            'activeVisitorsCount',
            'overstayAlerts',
            'todayEntriesCount',
            'recentGateLogs',
            'flats',
            'activeEmergency'
        ));
    }

    /**
     * Emergency Alert Trigger by Guard
     */
    public function emergencyTrigger(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alert_type' => ['required', 'in:fire,medical,security,gas_leak,general'],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $alert = EmergencyAlert::create([
            'triggered_by' => auth()->id(),
            'alert_type' => $validated['alert_type'],
            'title' => 'SECURITY DESK ALERT: '.$validated['title'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'status' => 'active',
        ]);

        AuditLog::log('security_emergency_trigger', 'emergency', $alert->id, "Guard triggered siren: {$alert->title} at {$alert->location}");

        return back()->with('emergency_siren', "EMERGENCY SIREN BROADCASTED: {$alert->title}");
    }
}
