@extends('layouts.app')

@section('title', 'Gate Security Touch Terminal')

@section('content')
<!-- Top Terminal Status Bar -->
<div class="row mb-3">
    <div class="col-12">
        <div class="p-3 bg-dark text-white rounded-3 shadow-md d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="p-2.5 bg-warning text-dark rounded-circle fw-bold fs-20">
                    <i class="ri-shield-user-fill"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-white heading-font">Security Gate Terminal & Checkpoint</h5>
                    <small class="text-white-50">Active Post: Main Gate A &bull; Duty Officer: {{ auth()->user()->name }}</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success fs-13 px-3 py-2">
                    <i class="ri-wifi-line me-1"></i> API Clearance Online (< 2s)
                </span>
                <button type="button" class="btn btn-danger btn-sm fw-bold px-3 py-2 pulse-siren" data-bs-toggle="modal" data-bs-target="#guardEmergencyModal">
                    <i class="ri-alarm-warning-fill me-1"></i> Trigger SOS Siren
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Primary Touch Action Buttons -->
<div class="row g-3 mb-4">
    <!-- QR Pass Verification Button -->
    <div class="col-md-4 col-sm-6">
        <a href="{{ route('security.verify') }}" class="card card-stat text-decoration-none h-100 border-primary border-2 bg-primary-subtle p-3 text-center d-flex flex-column justify-content-center">
            <div class="p-3 bg-primary text-white rounded-circle d-inline-flex mx-auto mb-2 shadow-sm">
                <i class="ri-qr-scan-2-line fs-32"></i>
            </div>
            <h4 class="fw-bold text-primary mb-1 heading-font">Scan / Verify Pass</h4>
            <p class="text-muted fs-13 mb-0">Instant QR scan & 6-digit PIN lookup</p>
        </a>
    </div>

    <!-- Walk-in Check-in Button -->
    <div class="col-md-4 col-sm-6">
        <a href="{{ route('security.walkin') }}" class="card card-stat text-decoration-none h-100 border-success border-2 bg-success-subtle p-3 text-center d-flex flex-column justify-content-center">
            <div class="p-3 bg-success text-white rounded-circle d-inline-flex mx-auto mb-2 shadow-sm">
                <i class="ri-user-add-line fs-32"></i>
            </div>
            <h4 class="fw-bold text-success mb-1 heading-font">Walk-in Check-in</h4>
            <p class="text-muted fs-13 mb-0">Register unannounced visitors & cabs</p>
        </a>
    </div>

    <!-- Overstay Alerts Button -->
    <div class="col-md-4 col-12">
        <a href="{{ route('security.overstay') }}" class="card card-stat text-decoration-none h-100 {{ $overstayAlerts->isNotEmpty() ? 'border-danger border-2 bg-danger-subtle pulse-siren' : 'bg-light' }} p-3 text-center d-flex flex-column justify-content-center">
            <div class="p-3 {{ $overstayAlerts->isNotEmpty() ? 'bg-danger' : 'bg-secondary' }} text-white rounded-circle d-inline-flex mx-auto mb-2 shadow-sm">
                <i class="ri-alarm-warning-line fs-32"></i>
            </div>
            <h4 class="fw-bold {{ $overstayAlerts->isNotEmpty() ? 'text-danger' : 'text-dark' }} mb-1 heading-font">
                Overstay Alerts ({{ $overstayAlerts->count() }})
            </h4>
            <p class="text-muted fs-13 mb-0">Vendors inside > 45 mins</p>
        </a>
    </div>
</div>

<!-- Gate Live Stream & Premise Counter -->
<div class="row g-3">
    <!-- Left: Real-Time Stream -->
    <div class="col-lg-8">
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-file-history-line me-1 text-primary"></i> Live Gate Stream</h5>
                    <small class="text-muted">Most recent entries and departures.</small>
                </div>
                <a href="{{ route('security.logs') }}" class="btn btn-light btn-sm text-primary">View Full Logs &rarr;</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-13">
                        <thead class="table-light">
                            <tr>
                                <th>Visitor / Vehicle</th>
                                <th>Target Flat</th>
                                <th>Entry Time</th>
                                <th>Status</th>
                                <th class="text-end">Checkout Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentGateLogs as $log)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $log->visitor_name }}</div>
                                        <small class="text-muted">{{ $log->vehicle_number ?? 'Pedestrian' }} @if($log->company) &bull; {{ $log->company }} @endif</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-dark fw-bold">Flat {{ $log->flat?->flat_number ?? 'N/A' }}</span>
                                    </td>
                                    <td>{{ $log->entry_time->format('h:i A') }} <small class="text-muted">({{ $log->entry_time->diffForHumans() }})</small></td>
                                    <td>
                                        @if($log->status === 'inside')
                                            <span class="badge badge-soft-primary"><i class="ri-record-circle-line me-1"></i> Inside</span>
                                        @elseif($log->status === 'overstay')
                                            <span class="badge badge-soft-danger pulse-siren"><i class="ri-alarm-warning-line me-1"></i> Overstay</span>
                                        @else
                                            <span class="badge badge-soft-success"><i class="ri-check-line me-1"></i> Departed</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($log->status !== 'checked_out')
                                            <form action="{{ route('security.logs.checkout', $log) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2.5 fs-12 fw-semibold">
                                                    <i class="ri-logout-box-r-line me-1"></i> Log Exit
                                                </button>
                                            </form>
                                        @else
                                            <small class="text-muted">{{ $log->exit_time?->format('h:i A') }}</small>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No visitors logged today yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Gate Stats -->
    <div class="col-lg-4">
        <div class="card card-stat mb-3">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-dashboard-line me-1 text-primary"></i> Premise Occupancy</h5>
            </div>
            <div class="card-body p-4 text-center">
                <span class="fs-12 fw-bold text-uppercase text-muted">Currently Inside Society</span>
                <h1 class="display-4 fw-bold heading-font text-primary my-2">{{ $activeVisitorsCount }}</h1>
                <small class="text-muted d-block mb-3">Total registered active visitors / cabs / delivery riders</small>

                <div class="p-3 bg-light rounded-3 text-start fs-13 border">
                    <div class="d-flex justify-content-between mb-1.5">
                        <span class="text-muted">Today's Total Entries:</span>
                        <b class="text-dark">{{ $todayEntriesCount }}</b>
                    </div>
                    <div class="d-flex justify-content-between mb-1.5">
                        <span class="text-muted">Overstaying (>45m):</span>
                        <b class="{{ $overstayAlerts->count() > 0 ? 'text-danger' : 'text-success' }}">{{ $overstayAlerts->count() }}</b>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Total Flats Connected:</span>
                        <b>{{ $flats->count() }}</b>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Guard Emergency SOS Modal -->
<div class="modal fade" id="guardEmergencyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-danger border-2">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold text-white"><i class="ri-alarm-warning-fill me-1"></i> Gate Security SOS Broadcast</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('security.emergency.trigger') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Hazard / Intrusion Type <span class="text-danger">*</span></label>
                        <select name="alert_type" class="form-select" required>
                            <option value="security">🚨 Unauthorized Intrusion / Security Threat</option>
                            <option value="fire">🔥 Fire / Explosion at Gate</option>
                            <option value="medical">🚑 Emergency Ambulance Clearance Needed</option>
                            <option value="gas_leak">⚠️ Gas Smell / Hazard</option>
                            <option value="general">📢 General Gate Lockdown Alert</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Alert Summary <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Unregistered vehicle attempted forced gate entry" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Exact Location <span class="text-danger">*</span></label>
                        <input type="text" name="location" class="form-control" value="Main Gate A (North Entrance)" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Guard Remarks</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Vehicle license, number of occupants, or situation details..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm fw-bold">Broadcast Siren SOS</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
