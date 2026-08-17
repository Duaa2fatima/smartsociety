<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HelpdeskPortalController extends Controller
{
    /**
     * Display Resident's Complaints & Tickets
     */
    public function index(): View
    {
        $user = auth()->user();

        $complaints = Complaint::with(['technician', 'flat'])
            ->where('resident_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('resident.complaints.index', compact('complaints'));
    }

    /**
     * Show New Complaint Form
     */
    public function create(): View
    {
        return view('resident.complaints.create');
    }

    /**
     * Store new complaint / maintenance ticket
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'category' => ['required', 'in:plumbing,electrical,elevator,carpentry,security,common_area,cleanliness,other'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'in:low,medium,high,emergency'],
            'photo' => ['nullable', 'image', 'max:5120'], // 5MB max
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('complaints', 'public');
        }

        // Generate Ticket Number
        $ticketNum = 'TKT-'.date('Y').'-'.str_pad((string) (Complaint::count() + 1), 4, '0', STR_PAD_LEFT);

        // Calculate SLA based on priority
        $slaHours = match ($validated['priority']) {
            'emergency' => 6,
            'high' => 24,
            'medium' => 48,
            default => 72,
        };

        $complaint = Complaint::create([
            'ticket_number' => $ticketNum,
            'resident_id' => $user->id,
            'flat_id' => $user->flat_id,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'photo_path' => $photoPath,
            'status' => 'pending',
            'sla_hours' => $slaHours,
            'sla_due_at' => now()->addHours($slaHours),
        ]);

        AuditLog::log('raise_ticket', 'helpdesk', $complaint->id, "Ticket {$complaint->ticket_number} raised: {$complaint->title}");

        return redirect()->route('resident.complaints.show', $complaint)
            ->with('success', "Maintenance Ticket #{$complaint->ticket_number} raised successfully! (Target SLA: {$slaHours} hours)");
    }

    /**
     * Show complaint details & timeline tracker
     */
    public function show(Complaint $complaint): View
    {
        $user = auth()->user();
        if ($complaint->resident_id !== $user->id && ! $user->isAdmin() && ! $user->isStaff()) {
            abort(403);
        }

        $complaint->load(['resident', 'flat', 'technician']);

        return view('resident.complaints.show', compact('complaint'));
    }
}
