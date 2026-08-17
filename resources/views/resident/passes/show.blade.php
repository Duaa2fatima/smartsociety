@extends('layouts.app')

@section('title', 'Digital QR Gate Pass #' . $pass->pass_code)

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <a href="{{ route('resident.passes.index') }}" class="text-muted text-decoration-none fs-13">
                    <i class="ri-arrow-left-line me-1"></i> Back to All Passes
                </a>
                <h4 class="page-title fw-bold heading-font mt-1 mb-0">Digital Visitor Pass</h4>
            </div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                    <i class="ri-printer-line me-1"></i> Print Pass
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <!-- Pass Card Container -->
        <div class="card card-stat border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
            <!-- Header Header Strip -->
            <div class="bg-primary text-white p-4 text-center" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6) !important;">
                <div class="d-flex align-items-center justify-content-center gap-1.5 mb-1">
                    <i class="ri-shield-check-fill fs-20"></i>
                    <span class="fw-bold fs-16 heading-font text-white">SmartSociety Gate Clearance</span>
                </div>
                <small class="text-white text-opacity-75">Pre-Approved Digital Entry Pass</small>

                <div class="mt-3">
                    <span class="badge {{ $pass->status === 'approved' ? 'bg-success text-white' : ($pass->status === 'checked_in' ? 'bg-info text-white' : 'bg-secondary text-white') }} px-3 py-1.5 rounded-pill text-uppercase fs-12">
                        <i class="ri-checkbox-circle-fill me-1"></i> Status: {{ $pass->status }}
                    </span>
                </div>
            </div>

            <!-- Pass Body -->
            <div class="card-body p-4 text-center bg-white">
                <!-- QR Code Box -->
                <div class="p-3 bg-light rounded-4 d-inline-block border mb-3 shadow-xs">
                    <div id="qrcode" class="d-flex justify-content-center"></div>
                </div>

                <!-- 6-digit PIN Box -->
                <div class="mb-3">
                    <small class="text-muted text-uppercase fw-bold fs-11 d-block mb-1">Gate Verification PIN (Numeric Key)</small>
                    <div class="display-6 fw-bold text-primary font-monospace tracking-wider">
                        {{ $pass->pass_code }}
                    </div>
                </div>

                <!-- Visitor Details -->
                <div class="border rounded-3 p-3 bg-light text-start fs-13 mb-3">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Visitor Name:</span>
                        <b class="text-dark">{{ $pass->visitor_name }}</b>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Category / Company:</span>
                        <span class="badge badge-soft-info text-capitalize">{{ $pass->visitor_type }} {{ $pass->company_name ? "({$pass->company_name})" : '' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Target Flat:</span>
                        <b class="text-dark">Flat {{ $pass->flat?->flat_number }} ({{ $pass->flat?->block }})</b>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted">Host Resident:</span>
                        <span class="text-dark">{{ $pass->resident?->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Vehicle License:</span>
                        <span class="text-dark">{{ $pass->vehicle_number ?? 'Pedestrian' }}</span>
                    </div>
                </div>

                <!-- Validity Time -->
                <div class="alert alert-info py-2 fs-12 mb-3">
                    <i class="ri-time-line me-1"></i> Valid from <b>{{ $pass->valid_from->format('M d, h:i A') }}</b> to <b>{{ $pass->valid_to->format('M d, h:i A') }}</b>
                </div>

                <!-- Share Buttons -->
                @php
                    $shareText = urlencode("Hi {$pass->visitor_name}, here is your SmartSociety Visitor Gate Pass for Flat {$pass->flat?->flat_number}.\n\nPass PIN: {$pass->pass_code}\nValid Till: {$pass->valid_to->format('h:i A')}\n\nPresent this PIN or QR code at the security gate for instant clearance.");
                @endphp
                <div class="d-grid gap-2">
                    <a href="https://api.whatsapp.com/send?text={{ $shareText }}" target="_blank" class="btn btn-success fw-bold py-2 rounded-pill shadow-xs">
                        <i class="ri-whatsapp-line me-1"></i> Share Gate Pass via WhatsApp
                    </a>
                </div>

            </div>

            <!-- Card Footer -->
            <div class="card-footer bg-light text-center py-2.5 text-muted fs-11">
                Scan via Security Gate Tablet &bull; Latency Target < 2 Seconds
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const qrPayload = JSON.stringify({
            code: "{{ $pass->pass_code }}",
            flat: "{{ $pass->flat?->flat_number }}",
            visitor: "{{ $pass->visitor_name }}",
            valid_to: "{{ $pass->valid_to->toIso8601String() }}"
        });

        new QRCode(document.getElementById("qrcode"), {
            text: qrPayload,
            width: 170,
            height: 170,
            colorDark : "#0f172a",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H
        });
    });
</script>
@endpush
