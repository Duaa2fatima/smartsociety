@extends('layouts.app')

@section('title', 'Community Facility & Amenity Booking')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Community Amenities & Facility Reservations</h4>
                <p class="text-muted fs-13 mb-0">Check real-time slot availability and reserve clubhouse lounges, swimming pools, tennis courts, and party halls.</p>
            </div>
        </div>
    </div>
</div>

<!-- Amenity Catalog Grid -->
<div class="row g-4 mb-4">
    @foreach($amenities as $amenity)
        <div class="col-lg-4 col-md-6">
            <div class="card card-stat h-100 d-flex flex-column justify-content-between bg-white overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="p-3 bg-primary-subtle text-primary rounded-3">
                            <i class="{{ $amenity->icon }} fs-24"></i>
                        </div>
                        <div class="text-end">
                            @if($amenity->fee_per_hour > 0)
                                <span class="badge bg-success-subtle text-success fs-13 fw-bold">${{ number_format($amenity->fee_per_hour, 0) }}/hr</span>
                            @else
                                <span class="badge bg-primary-subtle text-primary fs-13 fw-bold">Complimentary</span>
                            @endif
                            <small class="d-block text-muted fs-11 mt-0.5">Capacity: {{ $amenity->capacity }} persons</small>
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark mb-2 heading-font fs-16">{{ $amenity->name }}</h5>
                    <p class="text-muted fs-13 mb-3">{{ $amenity->description }}</p>

                    <div class="p-2.5 bg-light rounded-3 border fs-12 mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted"><i class="ri-time-line text-primary me-1"></i> Operating Hours:</span>
                            <b>{{ substr($amenity->open_time, 0, 5) }} - {{ substr($amenity->close_time, 0, 5) }}</b>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted"><i class="ri-hourglass-line text-primary me-1"></i> Slot Duration:</span>
                            <b>{{ $amenity->slot_duration_minutes }} Minutes</b>
                        </div>
                    </div>

                    @if($amenity->rules)
                        <small class="text-muted d-block fs-11 mb-3">
                            <i class="ri-shield-check-line text-success"></i> <b>Rules:</b> {{ $amenity->rules }}
                        </small>
                    @endif
                </div>

                <div class="card-footer bg-white border-top p-3">
                    <button type="button" class="btn btn-primary w-100 btn-sm rounded-pill fw-semibold shadow-xs" data-bs-toggle="modal" data-bs-target="#bookModal{{ $amenity->id }}">
                        <i class="ri-calendar-check-line me-1"></i> Reserve Slot
                    </button>
                </div>
            </div>
        </div>

        <!-- Reserve Amenity Modal -->
        <div class="modal fade text-start" id="bookModal{{ $amenity->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="{{ $amenity->icon }} me-1 text-primary"></i> Reserve {{ $amenity->name }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('resident.amenities.book') }}" method="POST">
                        @csrf
                        <input type="hidden" name="amenity_id" value="{{ $amenity->id }}">

                        <div class="modal-body">
                            <div class="p-3 bg-light rounded-3 mb-3 fs-12 text-muted">
                                <div><i class="ri-time-line"></i> Operational: <b>{{ substr($amenity->open_time, 0, 5) }} - {{ substr($amenity->close_time, 0, 5) }}</b></div>
                                <div><i class="ri-group-line"></i> Max Capacity: <b>{{ $amenity->capacity }} persons</b></div>
                                <div><i class="ri-money-dollar-circle-line"></i> Hourly Rate: <b>${{ number_format($amenity->fee_per_hour, 2) }}</b></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fs-13 fw-semibold">Reservation Date <span class="text-danger">*</span></label>
                                <input type="date" name="booking_date" class="form-control" value="{{ now()->addDay()->toDateString() }}" min="{{ now()->toDateString() }}" required>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fs-13 fw-semibold">Start Time (24h) <span class="text-danger">*</span></label>
                                    <input type="time" name="start_time" class="form-control" value="18:00" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fs-13 fw-semibold">Duration (Hours) <span class="text-danger">*</span></label>
                                    <select name="duration_hours" class="form-select" required>
                                        <option value="1">1 Hour</option>
                                        <option value="2" selected>2 Hours</option>
                                        <option value="3">3 Hours</option>
                                        <option value="4">4 Hours</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fs-13 fw-semibold">Estimated Guest Count <span class="text-danger">*</span></label>
                                <input type="number" name="guest_count" class="form-control" value="2" min="1" max="{{ $amenity->capacity }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fs-13 fw-semibold">Purpose / Special Requests</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Birthday gathering, requested evening illumination."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm fw-semibold">Confirm Reservation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- My Bookings Table -->
<div class="card card-stat">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-calendar-check-fill me-1 text-primary"></i> My Facility Reservations</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr>
                        <th>Booking Ref #</th>
                        <th>Facility / Amenity</th>
                        <th>Date & Time Slot</th>
                        <th>Guests</th>
                        <th>Fee</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myBookings as $bkg)
                        <tr>
                            <td class="fw-bold text-dark">{{ $bkg->booking_number }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $bkg->amenity?->name }}</div>
                            </td>
                            <td>
                                <b>{{ $bkg->booking_date->format('M d, Y') }}</b>
                                <small class="d-block text-muted">{{ substr($bkg->start_time, 0, 5) }} - {{ substr($bkg->end_time, 0, 5) }}</small>
                            </td>
                            <td>{{ $bkg->guest_count }} persons</td>
                            <td class="fw-semibold text-dark">${{ number_format($bkg->total_amount, 2) }}</td>
                            <td>
                                @if($bkg->status === 'confirmed')
                                    <span class="badge badge-soft-success"><i class="ri-checkbox-circle-fill me-1"></i> Confirmed</span>
                                @elseif($bkg->status === 'cancelled')
                                    <span class="badge badge-soft-danger">Cancelled</span>
                                @else
                                    <span class="badge badge-soft-secondary">{{ $bkg->status }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($bkg->status === 'confirmed' && $bkg->booking_date->greaterThanOrEqualTo(now()->toDateString()))
                                    <form action="{{ route('resident.amenities.cancel', $bkg) }}" method="POST" onsubmit="return confirm('Cancel this reservation?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 fs-12">Cancel</button>
                                    </form>
                                @else
                                    <span class="text-muted fs-12">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No reservations booked yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
