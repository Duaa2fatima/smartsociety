@extends('layouts.app')

@section('title', 'Society Guidelines & Community Bylaws')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <h4 class="page-title fw-bold heading-font mb-1">Society Guidelines & Community Bylaws</h4>
        <p class="text-muted fs-13 mb-0">Official rules and standard operating procedures governing peaceful community living at SmartSociety.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Parking Guidelines -->
    <div class="col-md-6">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="p-2.5 bg-primary-subtle text-primary rounded-3">
                        <i class="ri-car-fill fs-22"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark heading-font">1. Parking & Vehicle Movement</h5>
                </div>
                <ul class="fs-13 text-muted space-y-2 mb-0 ps-3">
                    <li class="mb-1.5">Residents must park only in their designated numbered parking bay (e.g. <code>P-A402-1</code>).</li>
                    <li class="mb-1.5">Driveway speed limit is strictly <b>15 km/h (10 mph)</b> across all society lanes and basements.</li>
                    <li class="mb-1.5">Visitor vehicles must be registered via the security gate pass or walk-in log.</li>
                    <li>EV charging is permissible only through authorized society-certified metering points.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Quiet Hours & Noise Control -->
    <div class="col-md-6">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="p-2.5 bg-warning-subtle text-warning rounded-3">
                        <i class="ri-volume-mute-fill fs-22"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark heading-font">2. Quiet Hours & Sound Decibel Limits</h5>
                </div>
                <ul class="fs-13 text-muted space-y-2 mb-0 ps-3">
                    <li class="mb-1.5">Quiet hours are observed between <b>10:00 PM to 06:00 AM</b> on all weekdays and weekends.</li>
                    <li class="mb-1.5">Heavy renovation drilling, hammering, and noisy construction are allowed only <b>Monday to Friday (10:00 AM - 05:00 PM)</b>.</li>
                    <li class="mb-1.5">Party hall musical equipment must reduce bass decibels past 10:00 PM in consideration of neighbors.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Amenity Conduct -->
    <div class="col-md-6">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="p-2.5 bg-success-subtle text-success rounded-3">
                        <i class="ri-community-fill fs-22"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark heading-font">3. Clubhouses, Swimming Pool & Sports Courts</h5>
                </div>
                <ul class="fs-13 text-muted space-y-2 mb-0 ps-3">
                    <li class="mb-1.5">Prior digital reservation via the resident portal is required for the clubhouse party hall and sports courts.</li>
                    <li class="mb-1.5">Proper nylon swimwear is mandatory for pool usage. Glassware and food items are prohibited poolside.</li>
                    <li class="mb-1.5">Non-marking sports shoes must be worn inside the indoor badminton and squash arenas.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Security & Gate Access -->
    <div class="col-md-6">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="p-2.5 bg-danger-subtle text-danger rounded-3">
                        <i class="ri-shield-keyhole-fill fs-22"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark heading-font">4. Gate Security & Visitor Pre-Approval</h5>
                </div>
                <ul class="fs-13 text-muted space-y-2 mb-0 ps-3">
                    <li class="mb-1.5">Residents are strongly advised to generate <b>Digital QR Gate Passes</b> in advance for deliveries, cabs, and guests.</li>
                    <li class="mb-1.5">Delivery riders staying inside society premises beyond <b>45 minutes</b> will trigger automated overstay alerts for security verification.</li>
                    <li class="mb-1.5">Emergency SOS siren activations must be reserved strictly for fire, medical, gas, or unauthorized intrusions.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
