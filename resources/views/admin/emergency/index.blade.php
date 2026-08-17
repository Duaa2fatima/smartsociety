@extends('layouts.app')

@section('title', 'Emergency Control Room & Directory')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1 text-danger">
                    <i class="ri-alarm-warning-fill me-1"></i> Society Emergency Control Center
                </h4>
                <p class="text-muted fs-13 mb-0">Manage emergency siren broadcasts, disaster response protocols, and society safety directory.</p>
            </div>
            <button type="button" class="btn btn-emergency-siren btn-sm pulse-siren px-3" data-bs-toggle="modal" data-bs-target="#emergencySirenModal">
                <i class="ri-broadcast-fill me-1"></i> Trigger Emergency Siren SOS
            </button>
        </div>
    </div>
</div>

<!-- Active Emergency Alerts -->
@if($activeAlerts->isNotEmpty())
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-danger border-2 shadow-lg pulse-siren">
                <div class="card-header bg-danger text-white py-3 d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 fw-bold fs-16 text-white">
                        <i class="ri-alarm-warning-fill me-2 fs-20"></i> ACTIVE EMERGENCY ALERT IN PROGRESS
                    </h5>
                    <span class="badge bg-white text-danger fw-bold text-uppercase fs-12">Immediate Action</span>
                </div>
                <div class="card-body p-4">
                    @foreach($activeAlerts as $alert)
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 p-3 bg-danger-subtle rounded-3 mb-2">
                            <div>
                                <span class="badge bg-danger text-white text-uppercase fs-11 mb-1">{{ $alert->alert_type }}</span>
                                <h4 class="fw-bold text-danger mb-1 heading-font">{{ $alert->title }}</h4>
                                <p class="text-dark fs-14 mb-1">{{ $alert->description }}</p>
                                <small class="text-muted"><i class="ri-map-pin-line"></i> <b>{{ $alert->location }}</b> &bull; Triggered by {{ $alert->triggerUser?->name }} at {{ $alert->created_at->format('h:i:s A') }}</small>
                            </div>
                            <form action="{{ route('admin.emergency.resolve', $alert) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success fw-bold px-4" onclick="return confirm('Mark this emergency as resolved?');">
                                    <i class="ri-checkbox-circle-fill me-1"></i> Mark Resolved
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif

<div class="row g-4">
    <!-- Left Column: Emergency Directory -->
    <div class="col-lg-8">
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-phone-fill me-1 text-danger"></i> Society Emergency Contact Directory</h5>
                    <small class="text-muted">Instant speed-dial contacts for gate security, local authorities, and crisis services.</small>
                </div>
                <button type="button" class="btn btn-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addContactModal">
                    <i class="ri-add-line me-1"></i> Add Contact
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-13">
                        <thead class="table-light">
                            <tr>
                                <th>Contact Service</th>
                                <th>Designation</th>
                                <th>Category</th>
                                <th>Phone Number</th>
                                <th>Availability</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contacts as $c)
                                <tr>
                                    <td class="fw-bold text-dark">{{ $c->name }}</td>
                                    <td>{{ $c->role_designation }}</td>
                                    <td>
                                        <span class="badge badge-soft-primary text-capitalize">{{ str_replace('_', ' ', $c->category) }}</span>
                                    </td>
                                    <td>
                                        <a href="tel:{{ $c->phone_number }}" class="fw-bold text-danger text-decoration-none">
                                            <i class="ri-phone-line me-1"></i> {{ $c->phone_number }}
                                        </a>
                                        @if($c->alternate_phone)
                                            <small class="d-block text-muted">{{ $c->alternate_phone }}</small>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-light text-secondary border">{{ $c->available_hours }}</span></td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.emergency.contacts.delete', $c) }}" method="POST" onsubmit="return confirm('Remove contact?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-0">
                                                <i class="ri-delete-bin-line fs-16"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Past Incident Log -->
    <div class="col-lg-4">
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-history-line me-1 text-secondary"></i> Past Incident Log</h5>
            </div>
            <div class="card-body p-3">
                @forelse($pastAlerts as $past)
                    <div class="p-2.5 border rounded-3 mb-2 bg-light fs-12">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="fw-bold text-dark text-truncate" style="max-width: 170px;">{{ $past->title }}</span>
                            <span class="badge badge-soft-success">Resolved</span>
                        </div>
                        <div class="text-muted">{{ $past->location }} &bull; {{ $past->created_at->format('M d, Y h:i A') }}</div>
                        <small class="text-muted d-block mt-1">Resolved by: {{ $past->resolver?->name ?? 'Admin' }}</small>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted fs-13">No past emergency incident logs recorded.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Add Contact Modal -->
<div class="modal fade" id="addContactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-phone-add-line me-1 text-primary"></i> Add Emergency Directory Contact</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.emergency.contacts.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Service / Organization Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. City Trauma Center Ambulance" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Role / Designation <span class="text-danger">*</span></label>
                        <input type="text" name="role_designation" class="form-control" placeholder="e.g. 24/7 Critical Response Unit" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Primary Phone <span class="text-danger">*</span></label>
                            <input type="text" name="phone_number" class="form-control" placeholder="e.g. +1 555-911-0000" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Alternate Line</label>
                            <input type="text" name="alternate_phone" class="form-control" placeholder="Optional">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="society_staff">Society Staff</option>
                                <option value="emergency_service">Emergency Service / Police</option>
                                <option value="medical">Hospital / Ambulance</option>
                                <option value="utility">Utility / Gas / Power</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Availability</label>
                            <input type="text" name="available_hours" class="form-control" value="24x7 Continuous" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">Save Contact</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
