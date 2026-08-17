<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\VisitorLog;
use App\Models\VisitorPass;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SecuritySupervisionController extends Controller
{
    /**
     * Display Security Supervision & Gate Logs Audit
     */
    public function index(Request $request): View
    {
        $query = VisitorLog::with(['flat', 'securityGuard', 'pass']);

        if ($request->filled('gate')) {
            $query->where('gate_name', $request->gate);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('visitor_type', $request->type);
        }

        if ($request->filled('date')) {
            $query->whereDate('entry_time', $request->date);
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

        $gates = VisitorLog::select('gate_name')->distinct()->pluck('gate_name');

        $activeInsideCount = VisitorLog::whereIn('status', ['inside', 'overstay'])->count();
        $overstayCount = VisitorLog::where('status', 'overstay')->count();
        $todayEntriesCount = VisitorLog::whereDate('entry_time', now()->toDateString())->count();
        $approvedPassesCount = VisitorPass::where('status', 'approved')->count();

        // Audit Trail Logs
        $auditLogs = AuditLog::with('user')->where('module', 'security')->latest()->take(10)->get();

        return view('admin.security-logs.index', compact(
            'logs',
            'gates',
            'activeInsideCount',
            'overstayCount',
            'todayEntriesCount',
            'approvedPassesCount',
            'auditLogs'
        ));
    }
}
