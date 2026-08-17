@extends('layouts.app')

@section('title', 'Maintenance Complaints & Helpdesk')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Maintenance Helpdesk & Service Tickets</h4>
                <p class="text-muted fs-13 mb-0">Track resolution status and SLA timelines for plumbing, electrical, and facility repair requests.</p>
            </div>
            <a href="{{ route('resident.complaints.create') }}" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm">
                <i class="ri-add-line me-1"></i> File New Complaint Ticket
            </a>
        </div>
    </div>
</div>

<div class="card card-stat">
    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-customer-service-2-line me-1 text-primary"></i> My Filed Maintenance Tickets</h5>
        <span class="badge badge-soft-primary">{{ $complaints->total() }} Total</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr>
                        <th>Ticket #</th>
                        <th>Subject & Description</th>
                        <th>Category</th>
                        <th>Priority / SLA</th>
                        <th>Technician</th>
                        <th>Status</th>
                        <th class="text-end">Timeline</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints as $c)
                        @php
                            $slaStatus = $c->sla_status;
                        @endphp
                        <tr>
                            <td class="fw-bold text-dark">{{ $c->ticket_number }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $c->title }}</div>
                                <small class="text-muted">{{ Str::limit($c->description, 60) }}</small>
                            </td>
                            <td>
                                <span class="badge badge-soft-info text-capitalize">{{ $c->category }}</span>
                            </td>
                            <td>
                                @if($c->priority === 'emergency')
                                    <span class="badge badge-soft-danger text-uppercase fs-10 pulse-siren">Emergency (6h)</span>
                                @elseif($c->priority === 'high')
                                    <span class="badge badge-soft-warning text-uppercase fs-10">High (24h)</span>
                                @else
                                    <span class="badge badge-soft-secondary text-uppercase fs-10">{{ $c->priority }}</span>
                                @endif

                                @if($slaStatus === 'breached')
                                    <small class="d-block text-danger fw-bold"><i class="ri-error-warning-fill"></i> SLA Breached</small>
                                @elseif($slaStatus === 'warning')
                                    <small class="d-block text-warning fw-bold"><i class="ri-time-line"></i> Expiring Soon</small>
                                @endif
                            </td>
                            <td>
                                @if($c->technician)
                                    <span class="fw-semibold text-dark">{{ $c->technician->name }}</span>
                                @else
                                    <span class="text-muted">Awaiting Assignment</span>
                                @endif
                            </td>
                            <td>
                                @if($c->status === 'resolved' || $c->status === 'closed')
                                    <span class="badge badge-soft-success"><i class="ri-checkbox-circle-fill me-1"></i> Resolved</span>
                                @elseif($c->status === 'in_progress')
                                    <span class="badge badge-soft-primary"><i class="ri-tools-line me-1"></i> In Progress</span>
                                @else
                                    <span class="badge badge-soft-warning"><i class="ri-time-line me-1"></i> Pending</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('resident.complaints.show', $c) }}" class="btn btn-sm btn-outline-primary py-1 px-2.5 fs-12">
                                    <i class="ri-timeline-view me-1"></i> Track SLA
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="ri-checkbox-circle-line fs-36 d-block mb-2 text-success"></i>
                                <h5>No active complaints filed</h5>
                                <p class="fs-13">All systems running smoothly in your unit.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($complaints->hasPages())
        <div class="card-footer bg-white border-top p-3">
            {{ $complaints->links() }}
        </div>
    @endif
</div>
@endsection
