@extends('layouts.app')

@section('title', 'Overstay & Delivery Alert Monitor')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('security.terminal') }}" class="text-muted text-decoration-none fs-13">
            <i class="ri-arrow-left-line me-1"></i> Back to Terminal
        </a>
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mt-1">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1 text-danger">
                    <i class="ri-alarm-warning-fill me-1"></i> Vendor & Delivery Overstay Alert Center
                </h4>
                <p class="text-muted fs-13 mb-0">Automated alerts for delivery partners, service vendors, and cabs present inside premises longer than 45 minutes.</p>
            </div>
            <a href="{{ route('security.logs') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ri-file-list-3-line me-1"></i> All Gate Logs
            </a>
        </div>
    </div>
</div>

<div class="row g-3">
    @forelse($alerts as $alert)
        @php
            $minutesInside = $alert->entry_time->diffInMinutes(now());
        @endphp
        <div class="col-lg-6">
            <div class="card card-stat border-danger border-2 shadow-sm bg-white">
                <div class="card-header bg-danger-subtle border-bottom border-danger py-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-danger text-white text-uppercase fs-11 pulse-siren">Overstay Alert</span>
                        <span class="badge badge-soft-danger text-capitalize fw-bold">{{ $alert->visitor_type }}</span>
                    </div>
                    <span class="text-danger fw-bold fs-13">
                        <i class="ri-time-line me-1"></i> {{ $minutesInside }} mins inside (>45m threshold)
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4 class="fw-bold text-dark mb-1 fs-18 heading-font">{{ $alert->visitor_name }}</h4>
                            <p class="text-muted fs-13 mb-0">{{ $alert->company ?? 'Personal Delivery / Cab' }} &bull; {{ $alert->vehicle_number ?? 'Pedestrian' }}</p>
                        </div>
                        <span class="badge bg-secondary-subtle text-dark fw-bold fs-13">Flat {{ $alert->flat?->flat_number ?? 'N/A' }}</span>
                    </div>

                    <div class="p-3 bg-light rounded-3 border mb-3 fs-13">
                        <div class="d-flex justify-content-between mb-1.5">
                            <span class="text-muted">Target Flat Resident:</span>
                            <b>{{ $alert->flat?->residents->first()?->name ?? 'Flat Occupant' }}</b>
                        </div>
                        <div class="d-flex justify-content-between mb-1.5">
                            <span class="text-muted">Resident Contact:</span>
                            <a href="tel:{{ $alert->flat?->residents->first()?->phone }}" class="text-primary fw-bold text-decoration-none">
                                <i class="ri-phone-line me-1"></i> {{ $alert->flat?->residents->first()?->phone ?? 'Phone on record' }}
                            </a>
                        </div>
                        <div class="d-flex justify-content-between mb-1.5">
                            <span class="text-muted">Visitor Contact:</span>
                            <a href="tel:{{ $alert->phone }}" class="text-dark fw-bold text-decoration-none">
                                <i class="ri-phone-line me-1"></i> {{ $alert->phone ?? 'Not provided' }}
                            </a>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Entry Timestamp:</span>
                            <span>{{ $alert->entry_time->format('h:i A') }} ({{ $alert->gate_name }})</span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-2">
                        <form action="{{ route('security.logs.checkout', $alert) }}" method="POST" class="flex-grow-1">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm w-100 fw-bold py-2">
                                <i class="ri-check-line me-1"></i> Record Departure / Exit Clearance
                            </button>
                        </form>
                        <a href="tel:{{ $alert->flat?->residents->first()?->phone }}" class="btn btn-outline-primary btn-sm px-3 py-2 fw-semibold">
                            <i class="ri-phone-fill me-1"></i> Intercom Call
                        </a>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 text-muted card card-stat p-5">
            <i class="ri-shield-check-line fs-48 d-block mb-2 text-success"></i>
            <h4 class="fw-bold text-dark">No Overstay Alerts</h4>
            <p class="fs-13 text-muted">All active vendors, delivery couriers, and visitors are within the approved time limits.</p>
        </div>
    @endforelse
</div>
@endsection
