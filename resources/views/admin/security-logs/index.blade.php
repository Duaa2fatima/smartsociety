@extends('layouts.app')

@section('title', 'Security Gate Supervision & Audit Trail')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Security Gate Supervision & Access Audit</h4>
                <p class="text-muted fs-13 mb-0">Real-time gate clearance audit logs, overstay alerts, visitor tracking, and guard activity monitoring.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('security.terminal') }}" target="_blank" class="btn btn-outline-warning btn-sm">
                    <i class="ri-external-link-line me-1"></i> Open Guard Terminal
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Security KPIs -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <span class="fs-12 fw-bold text-uppercase text-muted">Currently Inside Society</span>
                <h3 class="fw-bold heading-font text-primary my-1">{{ $activeInsideCount }}</h3>
                <small class="text-muted">Active visitors & vendors</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card card-stat bg-white h-100 {{ $overstayCount > 0 ? 'border-danger pulse-siren' : '' }}">
            <div class="card-body p-3">
                <span class="fs-12 fw-bold text-uppercase text-danger">Overstay Alerts (>45m)</span>
                <h3 class="fw-bold heading-font text-danger my-1">{{ $overstayCount }}</h3>
                <small class="text-danger">Unapproved extended vendor stays</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <span class="fs-12 fw-bold text-uppercase text-muted">Today's Gate Entries</span>
                <h3 class="fw-bold heading-font text-dark my-1">{{ $todayEntriesCount }}</h3>
                <small class="text-muted">All gates aggregate</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <span class="fs-12 fw-bold text-uppercase text-muted">Active Approved Passes</span>
                <h3 class="fw-bold heading-font text-success my-1">{{ $approvedPassesCount }}</h3>
                <small class="text-success">Pre-approved by residents</small>
            </div>
        </div>
    </div>
</div>

<!-- Gate Logs Filter -->
<div class="card card-stat mb-3">
    <div class="card-body p-3">
        <form action="{{ route('admin.security.logs') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="search" name="search" class="form-control form-control-sm" placeholder="Search visitor, phone, vehicle, flat..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="gate" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Gates</option>
                    @foreach($gates as $g)
                        <option value="{{ $g }}" {{ request('gate') == $g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="inside" {{ request('status') == 'inside' ? 'selected' : '' }}>Currently Inside</option>
                    <option value="overstay" {{ request('status') == 'overstay' ? 'selected' : '' }}>Overstay Alert</option>
                    <option value="checked_out" {{ request('status') == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <option value="guest" {{ request('type') == 'guest' ? 'selected' : '' }}>Guest</option>
                    <option value="delivery" {{ request('type') == 'delivery' ? 'selected' : '' }}>Delivery</option>
                    <option value="cab" {{ request('type') == 'cab' ? 'selected' : '' }}>Cab / Taxi</option>
                    <option value="service" {{ request('type') == 'service' ? 'selected' : '' }}>Technician / Vendor</option>
                    <option value="walkin" {{ request('type') == 'walkin' ? 'selected' : '' }}>Walk-in</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}" onchange="this.form.submit()">
                @if(request('search') || request('gate') || request('status') || request('type') || request('date'))
                    <a href="{{ route('admin.security.logs') }}" class="btn btn-light btn-sm"><i class="ri-close-line"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Logs Table -->
<div class="card card-stat mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-shield-line me-1 text-primary"></i> Master Security Gate Activity Log</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr>
                        <th>Visitor Details</th>
                        <th>Contact / Company</th>
                        <th>Vehicle #</th>
                        <th>Target Flat</th>
                        <th>Gate Point</th>
                        <th>Entry Timestamp</th>
                        <th>Exit Timestamp</th>
                        <th>Clearance Status</th>
                        <th>Duty Guard</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="fw-bold text-dark">
                                {{ $log->visitor_name }}
                                <span class="d-block badge badge-soft-info text-capitalize fs-10" style="max-width: 80px;">{{ $log->visitor_type }}</span>
                            </td>
                            <td>
                                <div>{{ $log->phone ?? 'N/A' }}</div>
                                <small class="text-muted">{{ $log->company ?? 'Personal' }}</small>
                            </td>
                            <td>
                                @if($log->vehicle_number)
                                    <span class="badge bg-light text-dark border">{{ $log->vehicle_number }}</span>
                                @else
                                    <span class="text-muted">Pedestrian</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-dark fw-bold">Flat {{ $log->flat?->flat_number ?? 'N/A' }}</span>
                            </td>
                            <td><small class="text-muted">{{ $log->gate_name }}</small></td>
                            <td>{{ $log->entry_time->format('M d, h:i A') }}</td>
                            <td>
                                @if($log->exit_time)
                                    {{ $log->exit_time->format('M d, h:i A') }}
                                @else
                                    <span class="text-muted">&mdash;</span>
                                @endif
                            </td>
                            <td>
                                @if($log->status === 'inside')
                                    <span class="badge badge-soft-primary"><i class="ri-record-circle-line me-1"></i> Inside</span>
                                @elseif($log->status === 'overstay')
                                    <span class="badge badge-soft-danger pulse-siren"><i class="ri-alarm-warning-line me-1"></i> Overstay</span>
                                @else
                                    <span class="badge badge-soft-success"><i class="ri-check-line me-1"></i> Departed</span>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $log->securityGuard?->name ?? 'System' }}</small></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">No security gate logs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages())
        <div class="card-footer bg-white border-top p-3">
            {{ $logs->links() }}
        </div>
    @endif
</div>

<!-- Immutable Security Audit Trail -->
<div class="card card-stat">
    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
        <div>
            <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-history-line me-1 text-secondary"></i> Immutable Security Audit Trail</h5>
            <small class="text-muted">Tamper-proof system records of gate clearance, pass generation, and emergency actions.</small>
        </div>
        <span class="badge bg-light text-secondary border">Audit Verified</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0 fs-12">
                <thead class="table-light">
                    <tr>
                        <th>Timestamp</th>
                        <th>Actor / User</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($auditLogs as $audit)
                        <tr>
                            <td class="text-muted">{{ $audit->created_at->format('M d, Y H:i:s') }}</td>
                            <td><b>{{ $audit->user?->name ?? 'System Event' }}</b></td>
                            <td><span class="badge bg-secondary-subtle text-secondary">{{ $audit->action }}</span></td>
                            <td>{{ $audit->details }}</td>
                            <td><code>{{ $audit->ip_address }}</code></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
