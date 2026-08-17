<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\VisitorLog;
use App\Models\VisitorPass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PassVerificationController extends Controller
{
    /**
     * Pass Verification Terminal View
     */
    public function index(Request $request): View
    {
        $passCode = $request->query('code');
        $pass = null;
        $searchPerformed = false;

        if ($passCode) {
            $searchPerformed = true;
            $pass = VisitorPass::with(['flat', 'resident'])->where('pass_code', trim($passCode))->first();
        }

        return view('security.verify', compact('pass', 'passCode', 'searchPerformed'));
    }

    /**
     * Instant Verification API / Lookup (<2s target)
     */
    public function lookup(Request $request): JsonResponse
    {
        $startTime = microtime(true);
        $code = trim($request->input('code', ''));

        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid 6-digit pass code or QR scan data.',
            ], 422);
        }

        $pass = VisitorPass::with(['flat', 'resident'])
            ->where('pass_code', $code)
            ->first();

        $latencyMs = round((microtime(true) - $startTime) * 1000, 2);

        if (! $pass) {
            return response()->json([
                'success' => false,
                'latency_ms' => $latencyMs,
                'message' => "Pass Code '{$code}' not found in society database.",
            ], 404);
        }

        $isExpired = now()->greaterThan($pass->valid_to);
        $isNotYetValid = now()->lessThan($pass->valid_from);

        return response()->json([
            'success' => true,
            'latency_ms' => $latencyMs,
            'pass' => [
                'id' => $pass->id,
                'pass_code' => $pass->pass_code,
                'visitor_name' => $pass->visitor_name,
                'visitor_phone' => $pass->visitor_phone,
                'visitor_type' => $pass->visitor_type,
                'company_name' => $pass->company_name,
                'vehicle_number' => $pass->vehicle_number,
                'flat_number' => $pass->flat?->flat_number,
                'resident_name' => $pass->resident?->name,
                'resident_phone' => $pass->resident?->phone,
                'valid_from' => $pass->valid_from->format('M d, Y h:i A'),
                'valid_to' => $pass->valid_to->format('M d, Y h:i A'),
                'status' => $pass->status,
                'is_expired' => $isExpired,
                'is_early' => $isNotYetValid,
                'is_clearable' => ($pass->status === 'approved' && ! $isExpired && ! $isNotYetValid),
            ],
        ]);
    }

    /**
     * Check-in visitor with pass
     */
    public function checkIn(Request $request, VisitorPass $pass): RedirectResponse
    {
        $guard = auth()->user();

        if ($pass->status === 'checked_in') {
            return back()->with('info', 'This pass is already checked in.');
        }

        if ($pass->status === 'expired' || now()->greaterThan($pass->valid_to)) {
            return back()->with('error', 'Pass has expired.');
        }

        $pass->update([
            'status' => 'checked_in',
            'checked_in_at' => now(),
            'checked_in_by' => $guard->id,
        ]);

        // Create Visitor Log record
        $log = VisitorLog::create([
            'pass_id' => $pass->id,
            'visitor_name' => $pass->visitor_name,
            'phone' => $pass->visitor_phone,
            'visitor_type' => $pass->visitor_type,
            'company' => $pass->company_name,
            'vehicle_number' => $pass->vehicle_number,
            'flat_id' => $pass->flat_id,
            'security_guard_id' => $guard->id,
            'entry_time' => now(),
            'status' => 'inside',
            'purpose' => "Pre-approved Pass #{$pass->pass_code} ({$pass->visitor_type})",
            'gate_name' => $request->input('gate_name', 'Main Gate A'),
        ]);

        AuditLog::log('gate_check_in', 'security', $pass->id, "Pass #{$pass->pass_code} checked in by Guard {$guard->name} at {$log->gate_name}");

        return redirect()->route('security.logs')
            ->with('success', "ACCESS GRANTED: {$pass->visitor_name} checked in to Flat {$pass->flat?->flat_number}.");
    }

    /**
     * Check-out visitor log
     */
    public function checkOut(Request $request, VisitorLog $log): RedirectResponse
    {
        $log->update([
            'status' => 'checked_out',
            'exit_time' => now(),
        ]);

        if ($log->pass) {
            $log->pass->update([
                'status' => 'checked_out',
                'checked_out_at' => now(),
            ]);
        }

        AuditLog::log('gate_check_out', 'security', $log->id, "Visitor {$log->visitor_name} checked out at ".now()->format('h:i A'));

        return back()->with('success', "DEPARTURE RECORDED: {$log->visitor_name} checked out.");
    }
}
