<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\AmenityBooking;
use App\Models\Complaint;
use App\Models\EmergencyAlert;
use App\Models\EmergencyContact;
use App\Models\MaintenanceInvoice;
use App\Models\Notice;
use App\Models\Poll;
use App\Models\VisitorPass;
use Illuminate\View\View;

class ResidentDashboardController extends Controller
{
    /**
     * Display Resident Personal Command Center
     */
    public function index(): View
    {
        $user = auth()->user()->load(['flat', 'vehicles', 'familyMembers']);
        $flat = $user->flat;

        // Invoices for resident
        $pendingInvoice = MaintenanceInvoice::where('flat_id', $flat?->id)
            ->where('status', '!=', 'paid')
            ->latest()
            ->first();

        $recentInvoices = MaintenanceInvoice::where('flat_id', $flat?->id)
            ->latest()
            ->take(3)
            ->get();

        // Active Gate Passes
        $activePasses = VisitorPass::where('resident_id', $user->id)
            ->whereIn('status', ['approved', 'checked_in'])
            ->where('valid_to', '>=', now())
            ->latest()
            ->get();

        // Active Complaints / Tickets
        $openComplaints = Complaint::where('resident_id', $user->id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->latest()
            ->get();

        // Upcoming Amenity Bookings
        $upcomingBookings = AmenityBooking::with('amenity')
            ->where('resident_id', $user->id)
            ->where('booking_date', '>=', now()->toDateString())
            ->where('status', 'confirmed')
            ->orderBy('booking_date')
            ->get();

        // Pinned & Recent Notices
        $notices = Notice::latest()->take(3)->get();

        // Active Poll
        $activePoll = Poll::with(['options.votes', 'votes'])
            ->where('is_active', true)
            ->latest()
            ->first();

        // Active Emergency Alert (if any)
        $activeEmergency = EmergencyAlert::where('status', 'active')->latest()->first();

        $emergencyContacts = EmergencyContact::take(4)->get();

        return view('resident.dashboard', compact(
            'user',
            'flat',
            'pendingInvoice',
            'recentInvoices',
            'activePasses',
            'openComplaints',
            'upcomingBookings',
            'notices',
            'activePoll',
            'activeEmergency',
            'emergencyContacts'
        ));
    }
}
