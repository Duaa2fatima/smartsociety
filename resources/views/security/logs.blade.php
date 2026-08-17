@extends('layouts.app')

@section('title', 'Real-Time Gate Logs & Checkouts')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Real-Time Security Gate Logs</h4>
                <p class="text-muted fs-13 mb-0">Monitor active visitors on premise and record departure checkouts.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('security.walkin') }}" class="btn btn-success btn-sm rounded-pill">
                    <i class="ri-user-add-line me-1"></i> New Walk-in Entry
                </a>
                <a href="{{ route('security.verify') }}" class="btn btn-primary btn-sm rounded-pill">
                    <i class="ri-qr-scan-2-line me-1"></i> Verify QR Pass
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card card-stat mb-3">
    <div class="card-body p-3">
        <form action="{{ route('security.logs') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="search" name="search" class="form-control form-control-sm" placeholder="Search visitor, phone, vehicle, or flat..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="inside" {{ request('status') == 'inside' ? 'selected' : '' }}>Currently Inside</option>
                    <option value="overstay" {{ request('status') == 'overstay' ? 'selected' : '' }}>Overstay Alert</option>
                    <option value="checked_out" {{ request('status') == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <option value="guest" {{ request('type') == 'guest' ? 'selected' : '' }}>Guest</option>
                    <option value="delivery" {{ request('type') == 'delivery' ? 'selected' : '' }}>Delivery</option>
                    <option value="cab" {{ request('type') == 'cab' ? 'selected' : '' }}>Cab / Taxi</option>
                    <option value="vendor" {{ request('type') == 'vendor' ? 'selected' : '' }}>Vendor / Service</option>
                    <option value="walkin" {{ request('type') == 'walkin' ? 'selected' : '' }}>Walk-in</option>
                </select>
            </div>
            <div class="col-md-1">
                @if(request('search') || request('status') || request('type'))
                    <a href="{{ route('security.logs') }}" class="btn btn-light btn-sm w-100"><i class="ri-close-line"></i></a>
                @else
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="ri-search-line"></i></button>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Logs Table -->
<div class="card card-stat">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr>
                        <th>Visitor Details</th>
                        <th>Phone / Company</th>
                        <th>Vehicle #</th>
                        <th>Target Residence</th>
                        <th>Entry Time</th>
                        <th>Status</th>
                        <th class="text-end">Departure Checkout</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $log->visitor_name }}</div>
                                <span class="badge badge-soft-info text-capitalize fs-10">{{ $log->visitor_type }}</span>
                                @if($log->purpose)
                                    <small class="text-muted d-block">{{ $log->purpose }}</small>
                                @endif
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
                                <small class="d-block text-muted">{{ $log->flat?->residents->first()?->name }}</small>
                            </td>
                            <td>
                                <b>{{ $log->entry_time->format('h:i A') }}</b>
                                <small class="d-block text-muted">{{ $log->entry_time->format('M d') }}</small>
                            </td>
                            <td>
                                @if($log->status === 'inside')
                                    <span class="badge badge-soft-primary"><i class="ri-record-circle-line me-1"></i> Inside</span>
                                @elseif($log->status === 'overstay')
                                    <span class="badge badge-soft-danger pulse-siren"><i class="ri-alarm-warning-line me-1"></i> Overstay</span>
                                @else
                                    <span class="badge badge-soft-success"><i class="ri-check-line me-1"></i> Checked Out</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($log->status !== 'checked_out')
                                    <form action="{{ route('security.logs.checkout', $log) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-3 fs-12 fw-semibold">
                                            <i class="ri-logout-box-r-line me-1"></i> Log Departure
                                        </button>
                                    </form>
                                @else
                                    <small class="text-muted">Exit: {{ $log->exit_time?->format('h:i A') }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No gate entries logged matching criteria.</td>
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
@endsection
