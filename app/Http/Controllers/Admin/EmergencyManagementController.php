<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\EmergencyAlert;
use App\Models\EmergencyContact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmergencyManagementController extends Controller
{
    /**
     * Emergency Control Room Dashboard
     */
    public function index(): View
    {
        $activeAlerts = EmergencyAlert::with(['triggerUser', 'resolver'])->where('status', 'active')->latest()->get();
        $pastAlerts = EmergencyAlert::with(['triggerUser', 'resolver'])->where('status', 'resolved')->latest()->take(10)->get();
        $contacts = EmergencyContact::orderBy('category')->orderBy('name')->get();

        return view('admin.emergency.index', compact('activeAlerts', 'pastAlerts', 'contacts'));
    }

    /**
     * Trigger Society-Wide Emergency Siren Broadcast
     */
    public function triggerSiren(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'alert_type' => ['required', 'in:fire,medical,security,gas_leak,general'],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $alert = EmergencyAlert::create([
            'triggered_by' => auth()->id(),
            'alert_type' => $validated['alert_type'],
            'title' => $validated['title'],
            'location' => $validated['location'] ?? 'Society Premises',
            'description' => $validated['description'],
            'status' => 'active',
        ]);

        AuditLog::log('emergency_siren_trigger', 'emergency', $alert->id, "EMERGENCY BROADCAST TRIGGERED: {$alert->title} ({$alert->alert_type})");

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Emergency Siren Broadcasted to all resident devices!',
                'alert' => $alert,
            ]);
        }

        return back()->with('emergency_siren', "EMERGENCY SIREN BROADCASTED: {$alert->title}");
    }

    /**
     * Resolve Emergency Alert
     */
    public function resolveAlert(Request $request, EmergencyAlert $alert): RedirectResponse
    {
        $alert->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'resolved_by' => auth()->id(),
        ]);

        AuditLog::log('emergency_siren_resolve', 'emergency', $alert->id, "Emergency Alert {$alert->title} resolved by ".auth()->user()->name);

        return back()->with('success', "Emergency Alert '{$alert->title}' has been marked RESOLVED.");
    }

    /**
     * Store new Emergency Contact
     */
    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role_designation' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:50'],
            'alternate_phone' => ['nullable', 'string', 'max:50'],
            'available_hours' => ['required', 'string', 'max:50'],
            'category' => ['required', 'in:society_staff,emergency_service,medical,utility'],
        ]);

        EmergencyContact::create($validated);

        return back()->with('success', 'Emergency contact added to directory.');
    }

    /**
     * Delete Emergency Contact
     */
    public function deleteContact(EmergencyContact $contact): RedirectResponse
    {
        $contact->delete();

        return back()->with('success', 'Emergency contact removed.');
    }
}
