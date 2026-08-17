@extends('layouts.app')

@section('title', 'Walk-in Visitor Check-in')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('security.terminal') }}" class="text-muted text-decoration-none fs-13">
            <i class="ri-arrow-left-line me-1"></i> Back to Terminal
        </a>
        <h4 class="page-title fw-bold heading-font mt-1 mb-1">Walk-in Visitor Fast Check-in</h4>
        <p class="text-muted fs-13 mb-0">Record details of unannounced visitors, delivery partners, and service vendors entering the premises.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-stat">
            <div class="card-body p-4 p-md-5">

                <form action="{{ route('security.walkin.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Visitor Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="visitor_name" class="form-control" placeholder="e.g. Robert Smith" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Visitor Mobile Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="+1 (555) 000-0000" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Visitor Type <span class="text-danger">*</span></label>
                            <select name="visitor_type" class="form-select" required>
                                <option value="guest">Guest / Personal Visit</option>
                                <option value="delivery">Courier / Parcel Delivery</option>
                                <option value="cab">Cab / Taxi Driver</option>
                                <option value="vendor">Vendor / Supplier</option>
                                <option value="service">Technician / Home Service</option>
                                <option value="walkin" selected>General Walk-in</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Company / Brand (if delivery/vendor)</label>
                            <input type="text" name="company" class="form-control" placeholder="e.g. Amazon, FedEx, Zomato, DHL">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Target Flat / Unit <span class="text-danger">*</span></label>
                            <select name="flat_id" class="form-select" required>
                                <option value="">Select Destination Flat</option>
                                @foreach($flats as $flat)
                                    <option value="{{ $flat->id }}">
                                        Flat {{ $flat->flat_number }} ({{ $flat->block }}) - {{ $flat->residents->first()?->name ?? 'Vacant' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Vehicle License Plate #</label>
                            <input type="text" name="vehicle_number" class="form-control" placeholder="e.g. NY-994-TRK (Leave blank for walk-in)">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Entry Gate Point <span class="text-danger">*</span></label>
                            <select name="gate_name" class="form-select" required>
                                <option value="Main Gate A (North Entrance)" selected>Main Gate A (North Entrance)</option>
                                <option value="Gate 2 (South Gate)">Gate 2 (South Gate)</option>
                                <option value="Basement Service Gate">Basement Service Gate</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Purpose of Visit</label>
                            <input type="text" name="purpose" class="form-control" placeholder="e.g. Delivering grocery package">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fs-13 fw-semibold">Visitor Photo Snapshot (Optional)</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small class="text-muted fs-11">Take webcam snapshot or upload ID photo for security records.</small>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                        <a href="{{ route('security.terminal') }}" class="btn btn-secondary btn-sm px-3">Cancel</a>
                        <button type="submit" class="btn btn-success fw-bold px-4 py-2 rounded-pill shadow-xs">
                            <i class="ri-user-add-fill me-1"></i> Register Entry & Open Gate
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
