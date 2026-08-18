@extends('layouts.app')

@section('title', 'Resident Dashboard')

@section('content')
<!-- Page Header -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle border border-2 border-primary-subtle shadow-sm object-fit-cover" width="48" height="48" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3b82f6&color=ffffff&bold=true&size=128'">
                <div>
                    <h4 class="page-title fw-bold heading-font mb-0">Welcome Home, {{ $user->name }}!</h4>
                    <p class="text-muted fs-13 mb-0">Flat {{ $flat?->flat_number ?? 'A-402' }} &bull; {{ $flat?->block ?? 'Block A' }} &bull; {{ $flat?->type ?? '2BHK' }} Residence</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('resident.passes.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="ri-qr-code-line me-1"></i> Pre-Approve Visitor Pass
                </a>
                <a href="{{ route('resident.complaints.create') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="ri-tools-line me-1"></i> Raise Helpdesk Ticket
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Active Emergency Banner if any -->
@if($activeEmergency)
    <div class="alert alert-danger pulse-siren d-flex align-items-center gap-3 p-3 rounded-3 shadow-md mb-4 border-2 border-danger" role="alert">
        <i class="ri-alarm-warning-fill fs-32 text-danger"></i>
        <div class="flex-grow-1">
            <h5 class="fw-bold mb-1 text-danger heading-font">CRITICAL ALERT: {{ $activeEmergency->title }}</h5>
            <p class="mb-0 fs-13 text-dark">{{ $activeEmergency->description }} &bull; Location: <b>{{ $activeEmergency->location }}</b></p>
        </div>
    </div>
@endif

<!-- Quick Stats / Status Cards -->
<div class="row g-3 mb-4">
    <!-- Maintenance Dues Status -->
    <div class="col-lg-3 col-sm-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 fw-bold text-uppercase text-muted">Maintenance Dues</span>
                    <div class="p-2 {{ $pendingInvoice ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} rounded-circle">
                        <i class="ri-bill-line fs-18"></i>
                    </div>
                </div>
                @if($pendingInvoice)
                    <h3 class="fw-bold heading-font text-danger my-1">${{ number_format($pendingInvoice->total_amount, 2) }}</h3>
                    <div class="d-flex align-items-center justify-content-between fs-12">
                        <span class="text-muted">Due: {{ $pendingInvoice->due_date->format('M d') }}</span>
                        <a href="{{ route('resident.invoices.show', $pendingInvoice) }}" class="badge bg-danger text-white text-decoration-none">Pay Online &rarr;</a>
                    </div>
                @else
                    <h3 class="fw-bold heading-font text-success my-1">Paid Up</h3>
                    <span class="badge badge-soft-success fs-11"><i class="ri-checkbox-circle-fill me-1"></i> No Outstanding Bills</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Active Gate Passes -->
    <div class="col-lg-3 col-sm-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 fw-bold text-uppercase text-muted">Active QR Gate Passes</span>
                    <div class="p-2 bg-primary-subtle text-primary rounded-circle">
                        <i class="ri-qr-code-line fs-18"></i>
                    </div>
                </div>
                <h3 class="fw-bold heading-font text-dark my-1">{{ $activePasses->count() }} <small class="fs-13 fw-normal text-muted">active</small></h3>
                <div class="d-flex align-items-center justify-content-between fs-12">
                    <span class="text-muted">Cleared for Gate Check</span>
                    <a href="{{ route('resident.passes.index') }}" class="text-primary text-decoration-none fw-semibold">View Passes &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Open Complaints -->
    <div class="col-lg-3 col-sm-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 fw-bold text-uppercase text-muted">Helpdesk Tickets</span>
                    <div class="p-2 bg-warning-subtle text-warning rounded-circle">
                        <i class="ri-customer-service-2-line fs-18"></i>
                    </div>
                </div>
                <h3 class="fw-bold heading-font text-dark my-1">{{ $openComplaints->count() }}</h3>
                <div class="d-flex align-items-center justify-content-between fs-12">
                    <span class="text-muted">In Progress / Pending</span>
                    <a href="{{ route('resident.complaints.index') }}" class="text-primary text-decoration-none fw-semibold">Track SLA &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Amenity Slot -->
    <div class="col-lg-3 col-sm-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 fw-bold text-uppercase text-muted">Facility Bookings</span>
                    <div class="p-2 bg-info-subtle text-info rounded-circle">
                        <i class="ri-calendar-check-line fs-18"></i>
                    </div>
                </div>
                <h3 class="fw-bold heading-font text-dark my-1">{{ $upcomingBookings->count() }} <small class="fs-13 fw-normal text-muted">slots</small></h3>
                <div class="d-flex align-items-center justify-content-between fs-12">
                    <span class="text-muted">Clubhouse, Pool, Court</span>
                    <a href="{{ route('resident.amenities.index') }}" class="text-primary text-decoration-none fw-semibold">Book Amenity &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Left Column: Active Passes & Invoices -->
    <div class="col-lg-8">
        <!-- Active Pre-Approved Passes -->
        <div class="card card-stat mb-3">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-qr-code-fill me-1 text-primary"></i> Active Visitor Gate Passes</h5>
                    <small class="text-muted">Share QR code or 6-digit key with your guests & delivery partners.</small>
                </div>
                <a href="{{ route('resident.passes.create') }}" class="btn btn-primary btn-sm rounded-pill">
                    <i class="ri-add-line me-1"></i> New Pass
                </a>
            </div>
            <div class="card-body p-3">
                @if($activePasses->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="ri-qr-code-line fs-36 d-block mb-2 text-secondary"></i>
                        <p class="mb-2 fw-semibold">No active visitor passes generated.</p>
                        <a href="{{ route('resident.passes.create') }}" class="btn btn-outline-primary btn-sm">Create Instant Gate Pass</a>
                    </div>
                @else
                    <div class="row g-2">
                        @foreach($activePasses as $pass)
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="badge badge-soft-info text-capitalize">{{ $pass->visitor_type }}</span>
                                            <span class="badge bg-primary text-white font-monospace fs-13">KEY: {{ $pass->pass_code }}</span>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1">{{ $pass->visitor_name }}</h6>
                                        <p class="text-muted fs-12 mb-2">{{ $pass->vehicle_number ?? 'No Vehicle' }} @if($pass->company_name) &bull; {{ $pass->company_name }} @endif</p>
                                    </div>
                                    <div class="border-top pt-2 d-flex align-items-center justify-content-between fs-12">
                                        <span class="text-muted">Valid till {{ $pass->valid_to->format('h:i A') }}</span>
                                        <a href="{{ route('resident.passes.show', $pass) }}" class="btn btn-sm btn-primary py-0 px-2 fs-12">
                                            <i class="ri-qr-code-line me-1"></i> View QR
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Maintenance Dues List -->
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-file-list-3-line me-1 text-primary"></i> Maintenance Invoices & Receipts</h5>
                    <small class="text-muted">Review charges and download official society payment receipts.</small>
                </div>
                <a href="{{ route('resident.invoices.index') }}" class="btn btn-light btn-sm text-primary">View All &rarr;</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-13">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice #</th>
                                <th>Month</th>
                                <th>Breakdown Summary</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentInvoices as $inv)
                                <tr>
                                    <td class="fw-bold text-dark">{{ $inv->invoice_number }}</td>
                                    <td>{{ $inv->billing_month }}</td>
                                    <td><small class="text-muted">Base: ${{ $inv->base_maintenance }} + Water: ${{ $inv->water_charges }} + Sec: ${{ $inv->security_charges }}</small></td>
                                    <td class="fw-bold text-dark">${{ number_format($inv->total_amount, 2) }}</td>
                                    <td>
                                        @if($inv->status === 'paid')
                                            <span class="badge badge-soft-success"><i class="ri-checkbox-circle-fill me-1"></i> Paid</span>
                                        @else
                                            <span class="badge badge-soft-danger"><i class="ri-time-line me-1"></i> Unpaid</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($inv->status === 'paid')
                                            <a href="{{ route('resident.invoices.receipt', $inv) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2 fs-12">
                                                <i class="ri-printer-line me-1"></i> Receipt
                                            </a>
                                        @else
                                            <a href="{{ route('resident.invoices.show', $inv) }}" class="btn btn-sm btn-danger py-0 px-2 fs-12">
                                                Pay Now
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-3 text-muted">No maintenance invoices available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Notices & Active Poll -->
    <div class="col-lg-4">
        <!-- Active Community Poll -->
        @if($activePoll)
            <div class="card card-stat mb-3 border-primary border-2">
                <div class="card-header bg-primary text-white py-2.5 d-flex align-items-center justify-content-between">
                    <h6 class="card-title mb-0 fw-bold fs-13 text-white"><i class="ri-vote-fill me-1"></i> Active Society Poll</h6>
                    <span class="badge bg-white text-primary text-uppercase fs-10">Live Voting</span>
                </div>
                <div class="card-body p-3">
                    <h6 class="fw-bold text-dark fs-14 mb-2 heading-font">{{ $activePoll->question }}</h6>
                    <p class="text-muted fs-12 mb-3">{{ $activePoll->description }}</p>

                    @php
                        $userHasVoted = $activePoll->hasUserVoted(auth()->id());
                        $totalVotes = $activePoll->total_votes;
                    @endphp

                    @if($userHasVoted)
                        <div class="alert alert-success py-1.5 fs-12 mb-3"><i class="ri-check-line me-1"></i> You have cast your vote!</div>
                        @foreach($activePoll->options as $opt)
                            @php
                                $votesCount = $opt->votes->count();
                                $pct = $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100, 1) : 0;
                            @endphp
                            <div class="mb-2">
                                <div class="d-flex justify-content-between fs-12 mb-0.5">
                                    <span class="text-dark">{{ $opt->option_text }}</span>
                                    <span class="fw-bold text-primary">{{ $pct }}%</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <form action="{{ route('resident.polls.vote', $activePoll) }}" method="POST">
                            @csrf
                            @foreach($activePoll->options as $opt)
                                <div class="form-check mb-2 fs-13">
                                    <input class="form-check-input" type="radio" name="poll_option_id" id="opt{{ $opt->id }}" value="{{ $opt->id }}" required>
                                    <label class="form-check-label text-dark fw-medium" for="opt{{ $opt->id }}">
                                        {{ $opt->option_text }}
                                    </label>
                                </div>
                            @endforeach
                            <button type="submit" class="btn btn-primary btn-sm w-100 mt-2 fw-semibold">
                                <i class="ri-check-line me-1"></i> Submit My Vote
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif

        <!-- Recent Society Notices -->
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-megaphone-line me-1 text-primary"></i> Society Circulars</h5>
                <a href="{{ route('resident.notices') }}" class="badge bg-light text-primary">View All</a>
            </div>
            <div class="card-body p-3">
                @forelse($notices as $n)
                    <div class="p-2.5 border rounded-3 mb-2 bg-light">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="badge badge-soft-info text-capitalize fs-10">{{ $n->category }}</span>
                            <small class="text-muted">{{ $n->created_at->format('M d') }}</small>
                        </div>
                        <h6 class="fw-bold fs-13 text-dark mb-1">{{ $n->title }}</h6>
                        <p class="text-muted fs-12 mb-0 text-truncate">{{ $n->content }}</p>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted fs-13">No notices at this time.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
