<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HelpdeskRoutingController extends Controller
{
    /**
     * Display Helpdesk & Complaint Triage Board
     */
    public function index(Request $request): View
    {
        $query = Complaint::with(['resident', 'flat', 'technician']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $complaints = $query->latest()->paginate(12);

        $technicians = User::whereIn('role', ['staff', 'admin'])->get();

        $stats = [
            'total' => Complaint::count(),
            'pending' => Complaint::where('status', 'pending')->count(),
            'in_progress' => Complaint::where('status', 'in_progress')->count(),
            'resolved' => Complaint::where('status', 'resolved')->count(),
            'breached_sla' => Complaint::where('status', '!=', 'resolved')
                ->where('status', '!=', 'closed')
                ->where('sla_due_at', '<', now())
                ->count(),
        ];

        return view('admin.helpdesk.index', compact('complaints', 'technicians', 'stats'));
    }

    /**
     * Assign Ticket to Technician with SLA
     */
    public function assign(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'assigned_to' => ['required', 'exists:users,id'],
            'sla_hours' => ['required', 'integer', 'min:1', 'max:168'],
            'notes' => ['nullable', 'string'],
        ]);

        $complaint->update([
            'assigned_to' => $validated['assigned_to'],
            'sla_hours' => $validated['sla_hours'],
            'sla_due_at' => now()->addHours($validated['sla_hours']),
            'status' => 'in_progress',
            'resolution_notes' => $validated['notes'] ? ($complaint->resolution_notes."\n".$validated['notes']) : $complaint->resolution_notes,
        ]);

        $tech = User::find($validated['assigned_to']);

        AuditLog::log('assign_ticket', 'helpdesk', $complaint->id, "Ticket {$complaint->ticket_number} assigned to {$tech->name} (SLA: {$validated['sla_hours']}h)");

        return back()->with('success', "Ticket {$complaint->ticket_number} assigned to {$tech->name}.");
    }

    /**
     * Update Complaint Status & Resolution Notes
     */
    public function updateStatus(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_progress,resolved,closed'],
            'resolution_notes' => ['nullable', 'string'],
        ]);

        $complaint->status = $validated['status'];
        if ($validated['status'] === 'resolved' || $validated['status'] === 'closed') {
            $complaint->resolved_at = now();
        }
        if (! empty($validated['resolution_notes'])) {
            $complaint->resolution_notes = $validated['resolution_notes'];
        }
        $complaint->save();

        AuditLog::log('update_ticket_status', 'helpdesk', $complaint->id, "Ticket {$complaint->ticket_number} status updated to {$validated['status']}");

        return back()->with('success', "Ticket {$complaint->ticket_number} marked as {$validated['status']}.");
    }
}
