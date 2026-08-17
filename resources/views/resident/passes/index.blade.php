@extends('layouts.app')

@section('title', 'Visitor Pre-Approvals & Digital QR Passes')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Pre-Approved Visitor Passes & Gate Clearance</h4>
                <p class="text-muted fs-13 mb-0">Generate digital QR gate passes with custom time windows for guests, delivery riders, and cab operators.</p>
            </div>
            <a href="{{ route('resident.passes.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                <i class="ri-add-line me-1"></i> Generate New Gate Pass
            </a>
        </div>
    </div>
</div>

<!-- Active Passes -->
<div class="card card-stat mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
        <div>
            <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-qr-code-line me-1 text-primary"></i> Currently Active Passes (Cleared for Gate Entry)</h5>
            <small class="text-muted">Security guards can scan this QR code or enter the 6-digit PIN at the gate checkpoint.</small>
        </div>
        <span class="badge badge-soft-success">{{ $activePasses->count() }} Active</span>
    </div>
    <div class="card-body p-3">
        @if($activePasses->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="ri-qr-code-line fs-40 d-block mb-2 text-secondary"></i>
                <h5 class="fw-bold">No active visitor passes</h5>
                <p class="fs-13 text-muted mb-3">Pre-approve your visitors in advance so they experience seamless, zero-wait clearance at the gate.</p>
                <a href="{{ route('resident.passes.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">Generate Digital Pass</a>
            </div>
        @else
            <div class="row g-3">
                @foreach($activePasses as $pass)
                    <div class="col-md-6 col-xl-4">
                        <div class="card border rounded-3 h-100 bg-light p-3 position-relative d-flex flex-column justify-content-between shadow-xs">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge badge-soft-info text-capitalize fs-11">{{ $pass->visitor_type }}</span>
                                    <span class="badge bg-primary text-white font-monospace fs-13 px-2 py-1">PIN: {{ $pass->pass_code }}</span>
                                </div>

                                <h5 class="fw-bold text-dark mb-1 fs-15">{{ $pass->visitor_name }}</h5>
                                <p class="text-muted fs-12 mb-2">
                                    {{ $pass->visitor_phone ?? 'No phone' }} &bull; {{ $pass->vehicle_number ?? 'Pedestrian' }}
                                    @if($pass->company_name) &bull; <b>{{ $pass->company_name }}</b> @endif
                                </p>

                                <div class="p-2 bg-white rounded-2 border fs-12 text-muted mb-3">
                                    <div><i class="ri-time-line text-primary me-1"></i> Valid From: <b>{{ $pass->valid_from->format('M d, h:i A') }}</b></div>
                                    <div><i class="ri-calendar-check-line text-danger me-1"></i> Valid Till: <b>{{ $pass->valid_to->format('M d, h:i A') }}</b></div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                <form action="{{ route('resident.passes.cancel', $pass) }}" method="POST" onsubmit="return confirm('Cancel this pass?');">
                                    @csrf
                                    <button type="submit" class="btn btn-link text-danger p-0 fs-12 text-decoration-none">
                                        <i class="ri-close-circle-line me-1"></i> Revoke
                                    </button>
                                </form>
                                <a href="{{ route('resident.passes.show', $pass) }}" class="btn btn-primary btn-sm rounded-pill px-3 fs-12">
                                    <i class="ri-qr-code-line me-1"></i> View QR Pass Card
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Past / Expired Passes Archive -->
<div class="card card-stat">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-history-line me-1 text-secondary"></i> Past Gate Passes Archive</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr>
                        <th>Pass Code</th>
                        <th>Visitor Name</th>
                        <th>Type / Company</th>
                        <th>Vehicle #</th>
                        <th>Valid Window</th>
                        <th>Status</th>
                        <th class="text-end">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pastPasses as $p)
                        <tr>
                            <td class="font-monospace fw-bold text-dark">{{ $p->pass_code }}</td>
                            <td class="fw-semibold text-dark">{{ $p->visitor_name }}</td>
                            <td><span class="badge badge-soft-info text-capitalize">{{ $p->visitor_type }}</span> {{ $p->company_name ? "({$p->company_name})" : '' }}</td>
                            <td>{{ $p->vehicle_number ?? 'None' }}</td>
                            <td>{{ $p->valid_from->format('M d, h:i A') }} - {{ $p->valid_to->format('h:i A') }}</td>
                            <td>
                                @if($p->status === 'checked_out')
                                    <span class="badge badge-soft-success">Completed Entry</span>
                                @elseif($p->status === 'cancelled')
                                    <span class="badge badge-soft-danger">Cancelled</span>
                                @else
                                    <span class="badge badge-soft-secondary text-capitalize">{{ $p->status }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('resident.passes.show', $p) }}" class="btn btn-sm btn-light text-primary py-0 px-2 fs-12">
                                    <i class="ri-eye-line"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No past gate pass history.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pastPasses->hasPages())
        <div class="card-footer bg-white border-top p-3">
            {{ $pastPasses->links() }}
        </div>
    @endif
</div>
@endsection
