@extends('layouts.app')

@section('title', 'Ticket #' . $complaint->ticket_number . ' - SLA Tracker')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('resident.complaints.index') }}" class="text-muted text-decoration-none fs-13">
            <i class="ri-arrow-left-line me-1"></i> Back to All Complaints
        </a>
        <h4 class="page-title fw-bold heading-font mt-1 mb-0">Helpdesk Ticket SLA Tracker</h4>
    </div>
</div>

<div class="row g-4">
    <!-- Left: Ticket Details & Photo -->
    <div class="col-lg-7">
        <div class="card card-stat mb-3">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="badge bg-secondary-subtle text-dark fw-bold me-2">{{ $complaint->ticket_number }}</span>
                    <span class="badge badge-soft-info text-capitalize">{{ $complaint->category }}</span>
                </div>
                @if($complaint->priority === 'emergency')
                    <span class="badge badge-soft-danger text-uppercase pulse-siren">Emergency (6h SLA)</span>
                @else
                    <span class="badge badge-soft-warning text-uppercase">{{ $complaint->priority }} Priority</span>
                @endif
            </div>
            <div class="card-body p-4">
                <h4 class="fw-bold text-dark mb-2 heading-font">{{ $complaint->title }}</h4>
                <p class="text-muted fs-14 mb-4">{{ $complaint->description }}</p>

                @if($complaint->photo_path)
                    <div class="mb-4">
                        <label class="form-label fs-12 fw-bold text-uppercase text-muted">Attached Fault Photo</label>
                        <div class="border rounded-3 p-2 bg-light d-inline-block">
                            <img src="{{ asset($complaint->photo_path) }}" alt="Fault Attachment" class="img-fluid rounded-2" style="max-height: 250px;">
                        </div>
                    </div>
                @endif

                @if($complaint->resolution_notes)
                    <div class="p-3 bg-success-subtle border border-success rounded-3 fs-13">
                        <h6 class="fw-bold text-success mb-1"><i class="ri-checkbox-circle-fill me-1"></i> Technician Resolution Notes:</h6>
                        <p class="mb-0 text-dark">{{ $complaint->resolution_notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right: SLA Timeline Tracker -->
    <div class="col-lg-5">
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-time-line me-1 text-primary"></i> Live SLA Resolution Timeline</h5>
            </div>
            <div class="card-body p-4">

                <!-- SLA Status Box -->
                <div class="p-3 bg-light rounded-3 mb-4 border">
                    <div class="d-flex justify-content-between fs-12 mb-1">
                        <span class="text-muted">Target SLA Window:</span>
                        <b>{{ $complaint->sla_hours }} Hours</b>
                    </div>
                    <div class="d-flex justify-content-between fs-12 mb-1">
                        <span class="text-muted">Assigned Technician:</span>
                        <b class="text-dark">{{ $complaint->technician?->name ?? 'Awaiting Assignment' }}</b>
                    </div>
                    <div class="d-flex justify-content-between fs-12">
                        <span class="text-muted">Deadline:</span>
                        <b class="{{ $complaint->sla_status === 'breached' ? 'text-danger' : 'text-primary' }}">
                            {{ $complaint->sla_due_at?->format('M d, h:i A') ?? 'Pending' }}
                        </b>
                    </div>
                </div>

                <!-- Timeline Milestones -->
                @php
                    $isPending = in_array($complaint->status, ['pending', 'in_progress', 'resolved', 'closed']);
                    $isAssigned = $complaint->assigned_to !== null;
                    $isInProgress = in_array($complaint->status, ['in_progress', 'resolved', 'closed']);
                    $isResolved = in_array($complaint->status, ['resolved', 'closed']);
                @endphp

                <div class="timeline position-relative ps-4" style="border-left: 2px dashed #cbd5e1;">
                    <!-- Step 1 -->
                    <div class="position-relative mb-4">
                        <span class="position-absolute translate-middle-x bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="left: -25px; width: 22px; height: 22px; top: 0;">
                            <i class="ri-check-line fs-12"></i>
                        </span>
                        <h6 class="fw-bold fs-13 mb-0 text-dark">Ticket Logged & Tagged</h6>
                        <small class="text-muted fs-11">{{ $complaint->created_at->format('M d, Y h:i A') }}</small>
                    </div>

                    <!-- Step 2 -->
                    <div class="position-relative mb-4">
                        <span class="position-absolute translate-middle-x {{ $isAssigned ? 'bg-success text-white' : 'bg-light text-muted border' }} rounded-circle d-flex align-items-center justify-content-center" style="left: -25px; width: 22px; height: 22px; top: 0;">
                            <i class="ri-check-line fs-12"></i>
                        </span>
                        <h6 class="fw-bold fs-13 mb-0 {{ $isAssigned ? 'text-dark' : 'text-muted' }}">Technician Assigned</h6>
                        <small class="text-muted fs-11">{{ $complaint->technician ? 'Assigned to ' . $complaint->technician->name : 'Pending admin triage' }}</small>
                    </div>

                    <!-- Step 3 -->
                    <div class="position-relative mb-4">
                        <span class="position-absolute translate-middle-x {{ $isInProgress ? 'bg-primary text-white' : 'bg-light text-muted border' }} rounded-circle d-flex align-items-center justify-content-center" style="left: -25px; width: 22px; height: 22px; top: 0;">
                            <i class="ri-tools-line fs-12"></i>
                        </span>
                        <h6 class="fw-bold fs-13 mb-0 {{ $isInProgress ? 'text-dark' : 'text-muted' }}">Repair Work In Progress</h6>
                        <small class="text-muted fs-11">{{ $isInProgress ? 'Technician resolving issue onsite' : 'Awaiting start' }}</small>
                    </div>

                    <!-- Step 4 -->
                    <div class="position-relative">
                        <span class="position-absolute translate-middle-x {{ $isResolved ? 'bg-success text-white' : 'bg-light text-muted border' }} rounded-circle d-flex align-items-center justify-content-center" style="left: -25px; width: 22px; height: 22px; top: 0;">
                            <i class="ri-checkbox-circle-fill fs-12"></i>
                        </span>
                        <h6 class="fw-bold fs-13 mb-0 {{ $isResolved ? 'text-success' : 'text-muted' }}">Resolved & Closed</h6>
                        <small class="text-muted fs-11">{{ $complaint->resolved_at ? 'Resolved at ' . $complaint->resolved_at->format('M d, h:i A') : 'Pending completion' }}</small>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
