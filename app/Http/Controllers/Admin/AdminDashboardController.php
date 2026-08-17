<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AmenityBooking;
use App\Models\Complaint;
use App\Models\EmergencyAlert;
use App\Models\Flat;
use App\Models\MaintenanceInvoice;
use App\Models\User;
use App\Models\VisitorLog;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display Society Executive Dashboard
     */
    public function index(): View
    {
        $totalFlats = Flat::count();
        $occupiedFlats = Flat::whereIn('occupancy_status', ['owner_occupied', 'tenant_occupied'])->count();
        $occupancyRate = $totalFlats > 0 ? round(($occupiedFlats / $totalFlats) * 100, 1) : 0;

        $totalResidents = User::where('role', 'resident')->count();
        $totalStaff = User::whereIn('role', ['security', 'staff'])->count();

        // Financial KPIs
        $currentMonth = now()->format('Y-m');
        $monthlyInvoices = MaintenanceInvoice::where('billing_month', $currentMonth)->get();
        $monthlyTarget = $monthlyInvoices->sum('total_amount');
        $monthlyCollected = MaintenanceInvoice::where('billing_month', $currentMonth)->where('status', 'paid')->sum('total_amount');
        $monthlyOutstanding = MaintenanceInvoice::where('status', '!=', 'paid')->sum('total_amount');
        $collectionPercentage = $monthlyTarget > 0 ? round(($monthlyCollected / $monthlyTarget) * 100, 1) : 0;

        // Security & Helpdesk KPIs
        $activeVisitorsInside = VisitorLog::where('status', 'inside')->orWhere('status', 'overstay')->count();
        $overstayCount = VisitorLog::where('status', 'overstay')->count();
        $pendingComplaints = Complaint::where('status', 'pending')->count();
        $inProgressComplaints = Complaint::where('status', 'in_progress')->count();
        $activeEmergencyAlerts = EmergencyAlert::where('status', 'active')->count();

        // Recent Data Lists
        $recentGateLogs = VisitorLog::with(['flat', 'securityGuard'])->latest()->take(6)->get();
        $recentComplaints = Complaint::with(['resident', 'flat', 'technician'])->latest()->take(5)->get();
        $upcomingBookings = AmenityBooking::with(['amenity', 'resident', 'flat'])->where('booking_date', '>=', now()->toDateString())->orderBy('booking_date')->take(4)->get();

        // Blocks occupancy summary
        $blocks = Flat::selectRaw('block, count(*) as total, sum(case when occupancy_status != "vacant" then 1 else 0 end) as occupied')
            ->groupBy('block')
            ->get();

        return view('admin.dashboard', compact(
            'totalFlats',
            'occupiedFlats',
            'occupancyRate',
            'totalResidents',
            'totalStaff',
            'monthlyTarget',
            'monthlyCollected',
            'monthlyOutstanding',
            'collectionPercentage',
            'activeVisitorsInside',
            'overstayCount',
            'pendingComplaints',
            'inProgressComplaints',
            'activeEmergencyAlerts',
            'recentGateLogs',
            'recentComplaints',
            'upcomingBookings',
            'blocks'
        ));
    }
}
