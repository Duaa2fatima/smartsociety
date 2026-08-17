@extends('layouts.app')

@section('title', 'Fast Pass Verification (<2s)')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('security.terminal') }}" class="text-muted text-decoration-none fs-13">
            <i class="ri-arrow-left-line me-1"></i> Back to Terminal
        </a>
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mt-1">
            <div>
                <h4 class="page-title fw-bold heading-font mb-0">High-Speed Pass Verification (< 2s Latency)</h4>
                <p class="text-muted fs-13 mb-0">Scan resident-generated QR codes or enter 6-digit numeric keys for instant entry clearance.</p>
            </div>
            <span class="badge bg-success-subtle text-success fs-13 px-3 py-1.5 align-self-start">
                <i class="ri-flashlight-fill text-warning me-1"></i> Latency Benchmark: Sub-2-Second Verification
            </span>
        </div>
    </div>
</div>

<div class="row justify-content-center g-4">
    <!-- Left Column: Input Keypad & Scanner -->
    <div class="col-lg-5">
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-keypad-line me-1 text-primary"></i> Enter Pass PIN or Scan QR</h5>
            </div>
            <div class="card-body p-4">
                <!-- Search Form -->
                <form action="{{ route('security.verify') }}" method="GET" id="verifyForm">
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">6-Digit Pass Code / QR Text</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="ri-qr-code-line text-muted"></i></span>
                            <input type="text" name="code" id="passCodeInput" class="form-control form-control-lg font-monospace fw-bold text-primary border-start-0 ps-0 fs-20" placeholder="e.g. 849201" value="{{ request('code') }}" autofocus required>
                            <button type="submit" class="btn btn-primary px-3 fw-bold" id="btnLookup">
                                <i class="ri-search-line me-1"></i> Verify
                            </button>
                        </div>
                    </div>
                </form>

                <!-- On-Screen Numeric Keypad for Touch Terminals -->
                <div class="p-3 bg-light rounded-3 border mb-3">
                    <small class="text-muted text-uppercase fw-bold fs-11 d-block mb-2 text-center">Touch Screen Keypad</small>
                    <div class="row g-2 text-center">
                        @for($i = 1; $i <= 9; $i++)
                            <div class="col-4">
                                <button type="button" class="btn btn-white border w-100 py-2.5 fs-18 fw-bold text-dark shadow-xs" onclick="appendKey('{{ $i }}')">{{ $i }}</button>
                            </div>
                        @endfor
                        <div class="col-4">
                            <button type="button" class="btn btn-outline-danger w-100 py-2.5 fs-14 fw-bold" onclick="clearKey()">Clear</button>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-white border w-100 py-2.5 fs-18 fw-bold text-dark shadow-xs" onclick="appendKey('0')">0</button>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-outline-secondary w-100 py-2.5 fs-14 fw-bold" onclick="backspaceKey()">&larr;</button>
                        </div>
                    </div>
                </div>

                <!-- Live Demo Pre-filled Test Keys -->
                <div class="fs-12 text-muted">
                    <span class="fw-bold text-dark">Try Demo Pass Codes:</span>
                    <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none mx-1" onclick="setAndSubmit('849201')"><code>849201</code> (Guest)</button> &bull;
                    <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none mx-1" onclick="setAndSubmit('513840')"><code>513840</code> (Amazon)</button> &bull;
                    <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none mx-1" onclick="setAndSubmit('729104')"><code>729104</code> (Uber)</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Verification Result & Clearance -->
    <div class="col-lg-7">
        @if($searchPerformed)
            @if($pass)
                @php
                    $isExpired = now()->greaterThan($pass->valid_to);
                    $isEarly = now()->lessThan($pass->valid_from);
                    $canEnter = ($pass->status === 'approved' && ! $isExpired && ! $isEarly);
                @endphp
                <div class="card card-stat border-0 shadow-md overflow-hidden">
                    <!-- Status Header Banner -->
                    @if($canEnter)
                        <div class="bg-success text-white p-3.5 text-center">
                            <h4 class="fw-bold mb-0 text-white heading-font"><i class="ri-checkbox-circle-fill me-1"></i> PASS VALID & APPROVED</h4>
                            <small class="text-white text-opacity-80">Cleared for Instant Gate Entry Clearance</small>
                        </div>
                    @elseif($pass->status === 'checked_in')
                        <div class="bg-info text-white p-3.5 text-center">
                            <h4 class="fw-bold mb-0 text-white heading-font"><i class="ri-information-fill me-1"></i> VISITOR ALREADY INSIDE</h4>
                            <small class="text-white text-opacity-80">Pass checked in at {{ $pass->checked_in_at?->format('h:i A') }}</small>
                        </div>
                    @elseif($isExpired)
                        <div class="bg-danger text-white p-3.5 text-center">
                            <h4 class="fw-bold mb-0 text-white heading-font"><i class="ri-close-circle-fill me-1"></i> PASS HAS EXPIRED</h4>
                            <small class="text-white text-opacity-80">Validity elapsed at {{ $pass->valid_to->format('h:i A') }}</small>
                        </div>
                    @else
                        <div class="bg-secondary text-white p-3.5 text-center">
                            <h4 class="fw-bold mb-0 text-white heading-font">PASS STATUS: {{ strtoupper($pass->status) }}</h4>
                        </div>
                    @endif

                    <div class="card-body p-4">
                        <div class="row g-3 fs-13 mb-4">
                            <div class="col-6">
                                <span class="text-muted fs-11 text-uppercase fw-bold">Visitor Full Name</span>
                                <h5 class="fw-bold text-dark mb-0 fs-16">{{ $pass->visitor_name }}</h5>
                                <small class="text-muted">{{ $pass->visitor_phone ?? 'No phone recorded' }}</small>
                            </div>
                            <div class="col-6 text-end">
                                <span class="text-muted fs-11 text-uppercase fw-bold">Visitor Category</span>
                                <div><span class="badge badge-soft-info text-capitalize fs-12">{{ $pass->visitor_type }}</span></div>
                                @if($pass->company_name)
                                    <small class="fw-bold text-dark">{{ $pass->company_name }}</small>
                                @endif
                            </div>

                            <div class="col-12 border-top pt-3">
                                <div class="p-3 bg-light rounded-3 border">
                                    <div class="d-flex justify-content-between mb-1.5">
                                        <span class="text-muted">Target Residence:</span>
                                        <b class="text-primary fs-14">Flat {{ $pass->flat?->flat_number }} ({{ $pass->flat?->block }})</b>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1.5">
                                        <span class="text-muted">Resident Host:</span>
                                        <b>{{ $pass->resident?->name }} ({{ $pass->resident?->phone ?? 'Phone on record' }})</b>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1.5">
                                        <span class="text-muted">Vehicle License:</span>
                                        <b class="text-dark">{{ $pass->vehicle_number ?? 'Pedestrian' }}</b>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Valid Window:</span>
                                        <span>{{ $pass->valid_from->format('h:i A') }} - {{ $pass->valid_to->format('h:i A') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Checkin Button Form -->
                        @if($canEnter)
                            <form action="{{ route('security.verify.checkin', $pass) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fs-12 fw-semibold">Entry Gate Point</label>
                                    <select name="gate_name" class="form-select form-select-sm">
                                        <option value="Main Gate A (North Entrance)" selected>Main Gate A (North Entrance)</option>
                                        <option value="Gate 2 (South Gate)">Gate 2 (South Gate)</option>
                                        <option value="Basement Service Gate">Basement Service Gate</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold py-3 shadow-md rounded-3">
                                    <i class="ri-checkbox-circle-fill me-1 fs-20 align-middle"></i> APPROVE ENTRY & OPEN BARRIER
                                </button>
                            </form>
                        @elseif($pass->status === 'checked_in')
                            <div class="alert alert-info py-2 fs-13 mb-0">
                                This visitor entered at {{ $pass->checked_in_at?->format('h:i A') }}.
                                <a href="{{ route('security.logs') }}" class="fw-bold text-primary">View in Live Logs &rarr;</a>
                            </div>
                        @else
                            <div class="alert alert-danger py-2 fs-13 mb-0">
                                <i class="ri-error-warning-fill me-1"></i> Access denied. Please request resident to issue a refreshed gate pass.
                            </div>
                        @endif

                    </div>
                </div>
            @else
                <div class="card card-stat border-danger border-2 text-center p-5">
                    <i class="ri-error-warning-fill fs-48 text-danger d-block mb-2"></i>
                    <h4 class="fw-bold text-danger heading-font">Pass Not Found</h4>
                    <p class="text-muted fs-13">The code "<b>{{ request('code') }}</b>" does not match any valid pass in the society records.</p>
                    <a href="{{ route('security.walkin') }}" class="btn btn-outline-primary btn-sm mx-auto">
                        <i class="ri-user-add-line me-1"></i> Register as Walk-in Visitor
                    </a>
                </div>
            @endif
        @else
            <div class="card card-stat text-center p-5 bg-white">
                <i class="ri-qr-scan-2-line fs-48 text-primary d-block mb-2"></i>
                <h4 class="fw-bold heading-font text-dark">Awaiting Pass Lookup</h4>
                <p class="text-muted fs-13 mb-0">Enter the 6-digit numeric pass PIN or scan the QR code to verify clearance status instantly.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function appendKey(num) {
        const input = document.getElementById('passCodeInput');
        if (input.value.length < 6) {
            input.value += num;
        }
        if (input.value.length === 6) {
            document.getElementById('verifyForm').submit();
        }
    }
    function clearKey() {
        document.getElementById('passCodeInput').value = '';
    }
    function backspaceKey() {
        const input = document.getElementById('passCodeInput');
        input.value = input.value.slice(0, -1);
    }
    function setAndSubmit(code) {
        document.getElementById('passCodeInput').value = code;
        document.getElementById('verifyForm').submit();
    }
</script>
@endpush
