@extends('layouts.app')

@section('title', 'Raise Maintenance Ticket')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('resident.complaints.index') }}" class="text-muted text-decoration-none fs-13">
            <i class="ri-arrow-left-line me-1"></i> Back to Complaints
        </a>
        <h4 class="page-title fw-bold heading-font mt-1 mb-1">File Maintenance / Helpdesk Ticket</h4>
        <p class="text-muted fs-13 mb-0">Submit a repair request with photo attachment and automatic SLA assignment.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-stat">
            <div class="card-body p-4 p-md-5">

                <form action="{{ route('resident.complaints.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Service Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="plumbing">🚰 Plumbing & Water Leakage</option>
                                <option value="electrical">⚡ Electrical & Lighting</option>
                                <option value="elevator">🛗 Elevator / Lift Malfunction</option>
                                <option value="carpentry">🪚 Carpentry & Doors</option>
                                <option value="security">🛡️ Security & Intercom</option>
                                <option value="cleanliness">🧹 Cleanliness & Waste Disposal</option>
                                <option value="common_area">🌳 Common Area & Garden</option>
                                <option value="other">🔧 Other Issue</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fs-13 fw-semibold">Urgency / Priority Level <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select" required>
                                <option value="emergency">🚨 Emergency / Hazard (6h SLA)</option>
                                <option value="high" selected>🔴 High Priority (24h SLA)</option>
                                <option value="medium">🟡 Medium Priority (48h SLA)</option>
                                <option value="low">🟢 Low Priority (72h SLA)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Problem Title / Summary <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Master bathroom sink drain pipe leakage" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Detailed Description of Defect <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Please describe the fault symptoms, exact location inside flat, and when it started occurring..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fs-13 fw-semibold">Fault Photo Attachment (Optional)</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small class="text-muted fs-11">Upload photo to help the technician arrive with the right spare parts.</small>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                        <a href="{{ route('resident.complaints.index') }}" class="btn btn-secondary btn-sm px-3">Cancel</a>
                        <button type="submit" class="btn btn-danger fw-semibold px-4 rounded-pill shadow-sm">
                            <i class="ri-send-plane-fill me-1"></i> Submit Maintenance Ticket
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
