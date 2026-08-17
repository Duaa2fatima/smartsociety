@extends('layouts.app')

@section('title', 'Generate Digital Visitor Pass')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('resident.passes.index') }}" class="text-muted text-decoration-none fs-13">
            <i class="ri-arrow-left-line me-1"></i> Back to Passes
        </a>
        <h4 class="page-title fw-bold heading-font mt-1 mb-1">Generate Pre-Approved Digital QR Gate Pass</h4>
        <p class="text-muted fs-13 mb-0">Create an instant gate pass with custom validity hours for guests, delivery riders, and cabs.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-stat">
            <div class="card-body p-4 p-md-5">

                <!-- Quick Presets -->
                <div class="mb-4">
                    <label class="form-label fs-13 fw-bold text-uppercase text-muted mb-2">Quick Preset Templates</label>
                    <div class="row g-2">
                        <div class="col-3">
                            <button type="button" class="btn btn-outline-primary w-100 py-2 text-center preset-btn" onclick="applyPreset('guest', 'Weekend Guest', '', 'guest')">
                                <i class="ri-user-heart-line fs-20 d-block mb-1"></i>
                                <span class="fs-12 fw-semibold">Personal Guest</span>
                            </button>
                        </div>
                        <div class="col-3">
                            <button type="button" class="btn btn-outline-warning w-100 py-2 text-center preset-btn" onclick="applyPreset('delivery', 'Amazon / Food Courier', 'Amazon Logistics', 'delivery')">
                                <i class="ri-takeaway-line fs-20 d-block mb-1"></i>
                                <span class="fs-12 fw-semibold">Package Delivery</span>
                            </button>
                        </div>
                        <div class="col-3">
                            <button type="button" class="btn btn-outline-info w-100 py-2 text-center preset-btn" onclick="applyPreset('cab', 'Uber / Taxi Driver', 'Uber', 'cab')">
                                <i class="ri-taxi-line fs-20 d-block mb-1"></i>
                                <span class="fs-12 fw-semibold">Cab / Taxi</span>
                            </button>
                        </div>
                        <div class="col-3">
                            <button type="button" class="btn btn-outline-secondary w-100 py-2 text-center preset-btn" onclick="applyPreset('service_technician', 'Home Appliance Technician', 'Urban Company', 'service_technician')">
                                <i class="ri-tools-line fs-20 d-block mb-1"></i>
                                <span class="fs-12 fw-semibold">Service Vendor</span>
                            </button>
                        </div>
                    </div>
                </div>

                <form action="{{ route('resident.passes.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Visitor / Driver Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="visitor_name" id="visitor_name" class="form-control" placeholder="e.g. Michael Chang" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Visitor Phone Number</label>
                            <input type="text" name="visitor_phone" id="visitor_phone" class="form-control" placeholder="+1 (555) 000-0000">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Visitor Category <span class="text-danger">*</span></label>
                            <select name="visitor_type" id="visitor_type" class="form-select" required>
                                <option value="guest">Personal Guest / Family</option>
                                <option value="delivery">Courier / Food Delivery</option>
                                <option value="cab">Cab / Taxi / Ride-hailing</option>
                                <option value="service_technician">Technician / Home Service</option>
                                <option value="other">Other Visitor</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Company / Provider Name</label>
                            <input type="text" name="company_name" id="company_name" class="form-control" placeholder="e.g. Amazon, Uber, Swiggy, FedEx">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Vehicle License Plate (Optional)</label>
                        <input type="text" name="vehicle_number" class="form-control" placeholder="e.g. NY-884-GUE (Leave blank for pedestrian)">
                    </div>

                    <!-- Time Window Range -->
                    <div class="p-3 bg-light rounded-3 mb-4 border">
                        <label class="form-label fs-13 fw-bold text-uppercase text-muted mb-2">Gate Validity Window</label>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label fs-12 fw-semibold">Valid From <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="valid_from" class="form-control form-control-sm" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fs-12 fw-semibold">Valid Until <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="valid_to" class="form-control form-control-sm" value="{{ now()->addHours(6)->format('Y-m-d\TH:i') }}" required>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-2 fs-11"><i class="ri-information-line"></i> Guard gate scanners will automatically reject passes presented outside this time window.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fs-13 fw-semibold">Visit Purpose / Guard Notes (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Bringing birthday gift, please direct to tower A elevator."></textarea>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                        <a href="{{ route('resident.passes.index') }}" class="btn btn-secondary btn-sm px-3">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-semibold px-4 rounded-pill shadow-sm">
                            <i class="ri-qr-code-line me-1"></i> Generate Digital QR Pass
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function applyPreset(type, name, company, category) {
        document.getElementById('visitor_type').value = category;
        document.getElementById('visitor_name').value = name;
        document.getElementById('company_name').value = company;
    }
</script>
@endpush
