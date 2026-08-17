@extends('layouts.app')

@section('title', 'Helpdesk Routing & SLA Tracking')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Helpdesk & Ticket SLA Management</h4>
                <p class="text-muted fs-13 mb-0">Triage resident maintenance requests, assign facility technicians, and track SLA compliance.</p>
            </div>
        </div>
    </div>
</div>

<!-- SLA Metrics Bar -->
<div class="row g-3 mb-4">
    <div class="col-md-2 col-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3 text-center">
                <span class="fs-12 fw-bold text-uppercase text-muted">Total Tickets</span>
                <h3 class="fw-bold heading-font my-1 text-dark">{{ $stats['total'] }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3 text-center">
                <span class="fs-12 fw-bold text-uppercase text-warning">Pending</span>
                <h3 class="fw-bold heading-font my-1 text-warning">{{ $stats['pending'] }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3 text-center">
                <span class="fs-12 fw-bold text-uppercase text-primary">In Progress</span>
                <h3 class="fw-bold heading-font my-1 text-primary">{{ $stats['in_progress'] }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3 text-center">
                <span class="fs-12 fw-bold text-uppercase text-success">Resolved</span>
                <h3 class="fw-bold heading-font my-1 text-success">{{ $stats['resolved'] }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="card card-stat bg-white h-100 {{ $stats['breached_sla'] > 0 ? 'border-danger pulse-siren' : '' }}">
            <div class="card-body p-3 text-center">
                <span class="fs-12 fw-bold text-uppercase text-danger">SLA Breaches</span>
                <h3 class="fw-bold heading-font my-1 text-danger">{{ $stats['breached_sla'] }} <small class="fs-12 fw-normal text-muted">tickets delayed</small></h3>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="card card-stat mb-3">
    <div class="card-body p-3">
        <form action="{{ route('admin.helpdesk') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Assignment</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="priority" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Priorities</option>
                    <option value="emergency" {{ request('priority') == 'emergency' ? 'selected' : '' }}>SOS Emergency (6h SLA)</option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High Priority (24h SLA)</option>
                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium (48h SLA)</option>
                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low (72h SLA)</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <option value="plumbing" {{ request('category') == 'plumbing' ? 'selected' : '' }}>Plumbing</option>
                    <option value="electrical" {{ request('category') == 'electrical' ? 'selected' : '' }}>Electrical</option>
                    <option value="elevator" {{ request('category') == 'elevator' ? 'selected' : '' }}>Elevator / Lift</option>
                    <option value="carpentry" {{ request('category') == 'carpentry' ? 'selected' : '' }}>Carpentry</option>
                    <option value="security" {{ request('category') == 'security' ? 'selected' : '' }}>Security</option>
                    <option value="common_area" {{ request('category') == 'common_area' ? 'selected' : '' }}>Common Area</option>
                </select>
            </div>
            <div class="col-md-1">
                @if(request('status') || request('priority') || request('category'))
                    <a href="{{ route('admin.helpdesk') }}" class="btn btn-light btn-sm w-100"><i class="ri-close-line"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Complaints Grid -->
<div class="row g-3">
    @forelse($complaints as $c)
        @php
            $slaStatus = $c->sla_status;
            $priorityClass = match($c->priority) {
                'emergency' => 'badge-soft-danger pulse-siren',
                'high' => 'badge-soft-warning',
                'medium' => 'badge-soft-info',
                default => 'badge-soft-secondary'
            };
        @endphp
        <div class="col-lg-4 col-md-6">
            <div class="card card-stat h-100">
                <div class="card-header bg-white border-bottom py-2.5 d-flex align-items-center justify-content-between">
                    <span class="badge bg-secondary-subtle text-dark fw-bold">{{ $c->ticket_number }}</span>
                    <span class="badge {{ $priorityClass }} text-uppercase fs-11">{{ $c->priority }} Priority</span>
                </div>
                <div class="card-body p-3">
                    <h5 class="fw-bold fs-14 text-dark mb-1">{{ $c->title }}</h5>
                    <p class="text-muted fs-12 mb-3" style="min-height: 36px;">{{ Str::limit($c->description, 90) }}</p>

                    <div class="d-flex align-items-center justify-content-between p-2 rounded-2 bg-light fs-12 mb-3">
                        <div>
                            <span class="text-muted">Flat:</span> <b>{{ $c->flat?->flat_number }}</b>
                            <small class="d-block text-muted">{{ $c->resident?->name }}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge badge-soft-primary text-capitalize">{{ $c->category }}</span>
                        </div>
                    </div>

                    <!-- SLA & Technician Info -->
                    <div class="d-flex align-items-center justify-content-between fs-12 mb-3">
                        <div>
                            <span class="text-muted">Technician:</span>
                            <div class="fw-semibold text-dark">{{ $c->technician?->name ?? 'Unassigned' }}</div>
                        </div>
                        <div class="text-end">
                            <span class="text-muted">Target SLA:</span>
                            @if($slaStatus === 'breached')
                                <div class="text-danger fw-bold"><i class="ri-error-warning-fill"></i> SLA Breached</div>
                            @elseif($slaStatus === 'warning')
                                <div class="text-warning fw-bold"><i class="ri-time-line"></i> Expiring Soon</div>
                            @elseif($slaStatus === 'resolved')
                                <div class="text-success fw-bold"><i class="ri-check-line"></i> Resolved</div>
                            @else
                                <div class="text-dark">{{ $c->sla_due_at?->diffForHumans() ?? '24 Hours' }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm flex-grow-1" data-bs-toggle="modal" data-bs-target="#assignModal{{ $c->id }}">
                            <i class="ri-user-shared-line me-1"></i> Assign
                        </button>
                        <button type="button" class="btn btn-primary btn-sm flex-grow-1" data-bs-toggle="modal" data-bs-target="#statusModal{{ $c->id }}">
                            <i class="ri-refresh-line me-1"></i> Update Status
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assign Modal -->
        <div class="modal fade text-start" id="assignModal{{ $c->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold"><i class="ri-user-shared-line me-1 text-primary"></i> Assign Technician - {{ $c->ticket_number }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.helpdesk.assign', $c) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fs-13 fw-semibold">Select Technician / Staff <span class="text-danger">*</span></label>
                                <select name="assigned_to" class="form-select" required>
                                    @foreach($technicians as $tech)
                                        <option value="{{ $tech->id }}" {{ $c->assigned_to === $tech->id ? 'selected' : '' }}>
                                            {{ $tech->name }} ({{ $tech->role }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fs-13 fw-semibold">SLA Window (Hours) <span class="text-danger">*</span></label>
                                <input type="number" name="sla_hours" class="form-control" value="{{ $c->sla_hours }}" min="1" max="168" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fs-13 fw-semibold">Instructions for Technician</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Inspect plumbing connection in Flat master toilet."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm fw-semibold">Assign Ticket</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Status Modal -->
        <div class="modal fade text-start" id="statusModal{{ $c->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold"><i class="ri-refresh-line me-1 text-primary"></i> Update Ticket Status - {{ $c->ticket_number }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.helpdesk.status', $c) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fs-13 fw-semibold">Ticket Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="pending" {{ $c->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $c->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="resolved" {{ $c->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="closed" {{ $c->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fs-13 fw-semibold">Resolution Notes / Action Taken</label>
                                <textarea name="resolution_notes" class="form-control" rows="3" placeholder="Describe work completed or parts replaced...">{{ $c->resolution_notes }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm fw-semibold">Update Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="ri-checkbox-circle-line fs-36 d-block mb-2 text-success"></i>
            <h5>No complaints matching filter</h5>
            <p class="fs-13">All maintenance requests are resolved and up to date.</p>
        </div>
    @endforelse
</div>

@if($complaints->hasPages())
    <div class="mt-4">
        {{ $complaints->links() }}
    </div>
@endif
@endsection
