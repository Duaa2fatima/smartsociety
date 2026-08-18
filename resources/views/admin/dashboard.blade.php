@extends('layouts.app')

@section('title', 'Society Executive Dashboard')

@section('content')
<!-- Page Header -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle border border-2 border-danger-subtle shadow-sm object-fit-cover" width="48" height="48" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=ef4444&color=ffffff&bold=true&size=128'">
                <div>
                    <h4 class="page-title fw-bold heading-font mb-0">Executive Society Dashboard</h4>
                    <p class="text-muted fs-13 mb-0">Welcome, {{ auth()->user()->name }} &bull; Live residential occupancy & SLA monitoring</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.billing') }}" class="btn btn-primary btn-sm">
                    <i class="ri-bill-line me-1"></i> Generate Monthly Invoices
                </a>
                <a href="{{ route('admin.notices') }}" class="btn btn-outline-primary btn-sm">
                    <i class="ri-notification-3-line me-1"></i> Broadcast Circular
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Primary KPI Metrics -->
<div class="row g-3 mb-4">
    <!-- Occupancy Metric -->
    <div class="col-xxl-3 col-sm-6">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 fw-bold text-uppercase text-muted">Flat Occupancy Rate</span>
                    <div class="p-2 bg-primary-subtle text-primary rounded-circle">
                        <i class="ri-home-8-line fs-18"></i>
                    </div>
                </div>
                <h3 class="fw-bold heading-font mb-1 text-dark">{{ $occupancyRate }}%</h3>
                <div class="d-flex align-items-center justify-content-between fs-12 text-muted">
                    <span><b>{{ $occupiedFlats }}</b> occupied of {{ $totalFlats }} units</span>
                    <span class="badge badge-soft-success">{{ $totalFlats - $occupiedFlats }} Vacant</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Maintenance Collection -->
    <div class="col-xxl-3 col-sm-6">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 fw-bold text-uppercase text-muted">August Dues Collection</span>
                    <div class="p-2 bg-success-subtle text-success rounded-circle">
                        <i class="ri-money-dollar-circle-line fs-18"></i>
                    </div>
                </div>
                <h3 class="fw-bold heading-font mb-1 text-success">${{ number_format($monthlyCollected, 2) }}</h3>
                <div class="d-flex align-items-center justify-content-between fs-12 text-muted">
                    <span>Target: ${{ number_format($monthlyTarget, 2) }}</span>
                    <span class="badge badge-soft-primary">{{ $collectionPercentage }}% Collected</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Visitors on Premise -->
    <div class="col-xxl-3 col-sm-6">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 fw-bold text-uppercase text-muted">Live Gate Visitors</span>
                    <div class="p-2 bg-warning-subtle text-warning rounded-circle">
                        <i class="ri-user-shared-line fs-18"></i>
                    </div>
                </div>
                <h3 class="fw-bold heading-font mb-1 text-dark">{{ $activeVisitorsInside }} <small class="fs-13 fw-normal text-muted">inside premises</small></h3>
                <div class="d-flex align-items-center justify-content-between fs-12">
                    <span class="text-muted">Total Residents: {{ $totalResidents }}</span>
                    @if($overstayCount > 0)
                        <span class="badge badge-soft-danger"><i class="ri-alarm-warning-line"></i> {{ $overstayCount }} Overstay Alert</span>
                    @else
                        <span class="badge badge-soft-success">Normal Duration</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Helpdesk & SLA Status -->
    <div class="col-xxl-3 col-sm-6">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 fw-bold text-uppercase text-muted">Open Helpdesk Tickets</span>
                    <div class="p-2 bg-info-subtle text-info rounded-circle">
                        <i class="ri-customer-service-2-line fs-18"></i>
                    </div>
                </div>
                <h3 class="fw-bold heading-font mb-1 text-dark">{{ $pendingComplaints + $inProgressComplaints }}</h3>
                <div class="d-flex align-items-center justify-content-between fs-12 text-muted">
                    <span>{{ $pendingComplaints }} Pending &bull; {{ $inProgressComplaints }} In Progress</span>
                    <a href="{{ route('admin.helpdesk') }}" class="text-primary text-decoration-none fw-semibold">Manage &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Left Column: Block Occupancy & Live Gate Activity -->
    <div class="col-lg-8">
        <!-- Block Occupancy Summary -->
        <div class="card card-stat mb-3">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-building-2-line me-1 text-primary"></i> Residential Tower Occupancy Breakdown</h5>
                <a href="{{ route('admin.flats') }}" class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="ri-layout-grid-line me-1"></i> Interactive Occupancy Map
                </a>
            </div>
            <div class="card-body p-3">
                <div class="row g-3">
                    @foreach($blocks as $b)
                        @php
                            $rate = $b->total > 0 ? round(($b->occupied / $b->total) * 100) : 0;
                        @endphp
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 bg-light">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h6 class="fw-bold mb-0 text-dark">{{ $b->block }}</h6>
                                    <span class="badge badge-soft-primary">{{ $b->occupied }} / {{ $b->total }} Flats</span>
                                </div>
                                <div class="progress mb-2" style="height: 6px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $rate }}%" aria-valuenow="{{ $rate }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="d-flex justify-content-between fs-12 text-muted">
                                    <span>Occupancy:</span>
                                    <span class="fw-bold text-dark">{{ $rate }}%</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Gate Clearance Logs -->
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-shield-check-line me-1 text-success"></i> Real-time Gate Security Stream</h5>
                    <small class="text-muted">Live entries, pre-approved QR pass verifications, and departure checkouts.</small>
                </div>
                <a href="{{ route('admin.security.logs') }}" class="btn btn-light btn-sm text-primary">View All Logs &rarr;</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-13">
                        <thead class="table-light">
                            <tr>
                                <th>Visitor / Vehicle</th>
                                <th>Target Flat</th>
                                <th>Category</th>
                                <th>Entry Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentGateLogs as $log)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $log->visitor_name }}</div>
                                        <small class="text-muted">{{ $log->vehicle_number ?? 'No Vehicle' }} @if($log->company) &bull; {{ $log->company }} @endif</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary fw-bold">Flat {{ $log->flat?->flat_number ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-soft-info text-capitalize">{{ $log->visitor_type }}</span>
                                    </td>
                                    <td>{{ $log->entry_time->format('h:i A') }} <small class="text-muted">({{ $log->entry_time->diffForHumans() }})</small></td>
                                    <td>
                                        @if($log->status === 'inside')
                                            <span class="badge badge-soft-primary"><i class="ri-record-circle-line me-1"></i> Inside</span>
                                        @elseif($log->status === 'overstay')
                                            <span class="badge badge-soft-danger pulse-siren"><i class="ri-alarm-warning-line me-1"></i> Overstay</span>
                                        @else
                                            <span class="badge badge-soft-success"><i class="ri-check-line me-1"></i> Checked Out</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No gate entries logged today yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Priority Tickets & Amenity Schedules -->
    <div class="col-lg-4">
        <!-- Priority Complaints -->
        <div class="card card-stat mb-3">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-tools-line me-1 text-danger"></i> Urgent Helpdesk Tickets</h5>
                <a href="{{ route('admin.helpdesk') }}" class="badge bg-light text-primary">View All</a>
            </div>
            <div class="card-body p-3">
                @forelse($recentComplaints as $c)
                    <div class="p-2.5 border rounded-3 mb-2 bg-light">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="fw-bold text-dark fs-13 text-truncate" style="max-width: 180px;">{{ $c->title }}</span>
                            @if($c->priority === 'emergency')
                                <span class="badge badge-soft-danger text-uppercase fs-11">SOS Emergency</span>
                            @elseif($c->priority === 'high')
                                <span class="badge badge-soft-warning text-uppercase fs-11">High</span>
                            @else
                                <span class="badge badge-soft-info text-uppercase fs-11">{{ $c->priority }}</span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center justify-content-between fs-12 text-muted">
                            <span>Flat {{ $c->flat?->flat_number }} &bull; {{ $c->resident?->name }}</span>
                            <span class="text-capitalize badge bg-white border">{{ $c->status }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted fs-13">All resident tickets resolved!</div>
                @endforelse
            </div>
        </div>

        <!-- Upcoming Facility Reservations -->
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-calendar-event-line me-1 text-primary"></i> Facility Bookings</h5>
                <span class="badge badge-soft-primary">Upcoming</span>
            </div>
            <div class="card-body p-3">
                @forelse($upcomingBookings as $bkg)
                    <div class="d-flex align-items-center gap-2 py-2 border-bottom last-border-0">
                        <div class="p-2 bg-primary-subtle text-primary rounded-3">
                            <i class="{{ $bkg->amenity?->icon ?? 'ri-building-line' }} fs-18"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold fs-13 text-dark">{{ $bkg->amenity?->name }}</h6>
                            <small class="text-muted">Flat {{ $bkg->flat?->flat_number }} &bull; {{ $bkg->booking_date->format('M d') }} ({{ substr($bkg->start_time, 0, 5) }} - {{ substr($bkg->end_time, 0, 5) }})</small>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted fs-13">No upcoming amenity bookings.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
