@extends('layouts.app')

@section('title', 'Flat Occupancy Map & Management')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Residential Flat Occupancy Matrix</h4>
                <p class="text-muted fs-13 mb-0">Visual architectural floor plan and occupancy status map across all residential blocks.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.residents') }}" class="btn btn-outline-primary btn-sm">
                    <i class="ri-team-line me-1"></i> Resident Directory
                </a>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addFlatModal">
                    <i class="ri-add-line me-1"></i> Add Residential Flat
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Occupancy Legend & Filter Bar -->
<div class="card card-stat mb-4">
    <div class="card-body p-3">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-3 fs-13">
                    <span class="fw-bold text-muted text-uppercase fs-12">Legend:</span>
                    <span class="d-inline-flex align-items-center gap-1.5">
                        <span class="badge bg-primary" style="width: 12px; height: 12px; border-radius: 3px;"></span> Owner Occupied
                    </span>
                    <span class="d-inline-flex align-items-center gap-1.5">
                        <span class="badge bg-purple text-white" style="width: 12px; height: 12px; border-radius: 3px; background-color: #8b5cf6;"></span> Tenant Occupied
                    </span>
                    <span class="d-inline-flex align-items-center gap-1.5">
                        <span class="badge bg-secondary-subtle border border-secondary" style="width: 12px; height: 12px; border-radius: 3px;"></span> Vacant
                    </span>
                </div>
            </div>
            <div class="col-lg-5 text-lg-end">
                <form action="{{ route('admin.flats') }}" method="GET" class="d-flex gap-2 justify-content-lg-end">
                    <select name="block" class="form-select form-select-sm" style="max-width: 150px;" onchange="this.form.submit()">
                        <option value="">All Blocks</option>
                        @foreach($blocks as $b)
                            <option value="{{ $b }}" {{ request('block') == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="form-select form-select-sm" style="max-width: 160px;" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="owner_occupied" {{ request('status') == 'owner_occupied' ? 'selected' : '' }}>Owner Occupied</option>
                        <option value="tenant_occupied" {{ request('status') == 'tenant_occupied' ? 'selected' : '' }}>Tenant Occupied</option>
                        <option value="vacant" {{ request('status') == 'vacant' ? 'selected' : '' }}>Vacant</option>
                    </select>

                    @if(request('block') || request('status'))
                        <a href="{{ route('admin.flats') }}" class="btn btn-light btn-sm"><i class="ri-close-line"></i></a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Visual Flat Matrix by Block -->
<div class="row g-4 mb-4">
    @foreach($flatsByBlock as $blockName => $blockList)
        <div class="col-xl-4 col-md-6">
            <div class="card card-stat h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 fw-bold fs-15 text-dark">
                        <i class="ri-building-line me-1 text-primary"></i> {{ $blockName }} Floor Matrix
                    </h5>
                    <span class="badge badge-soft-primary">{{ $blockList->count() }} Total Units</span>
                </div>
                <div class="card-body p-3">
                    <div class="row g-2">
                        @foreach($blockList as $flat)
                            @php
                                $statusClass = match($flat->occupancy_status) {
                                    'owner_occupied' => 'border-primary bg-primary-subtle text-primary',
                                    'tenant_occupied' => 'border-info bg-info-subtle text-info',
                                    default => 'border-secondary-subtle bg-light text-muted'
                                };
                                $statusBadge = match($flat->occupancy_status) {
                                    'owner_occupied' => 'Owner',
                                    'tenant_occupied' => 'Tenant',
                                    default => 'Vacant'
                                };
                            @endphp
                            <div class="col-6">
                                <div class="p-2.5 border rounded-3 text-center {{ $statusClass }} position-relative transition-all" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#flatModal{{ $flat->id }}">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="fw-bold fs-14">{{ $flat->flat_number }}</span>
                                        <span class="badge bg-white text-dark shadow-xs fs-10 text-uppercase">{{ $statusBadge }}</span>
                                    </div>
                                    <div class="fs-11 text-truncate text-muted text-start">
                                        {{ $flat->type }} &bull; {{ $flat->square_feet }} sqft
                                    </div>
                                    <div class="fs-11 text-truncate fw-semibold text-dark text-start mt-1">
                                        <i class="ri-user-3-line fs-11"></i> {{ $flat->residents->first()?->name ?? ($flat->owner_name ?? 'No Resident') }}
                                    </div>
                                </div>
                            </div>

                            <!-- Flat Detail & Onboarding Modal -->
                            <div class="modal fade text-start" id="flatModal{{ $flat->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title fw-bold">
                                                <i class="ri-home-4-line me-1 text-primary"></i> Flat {{ $flat->flat_number }} ({{ $flat->block }})
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="row g-2 mb-3 fs-13">
                                                <div class="col-6"><span class="text-muted">Type:</span> <b>{{ $flat->type }}</b></div>
                                                <div class="col-6"><span class="text-muted">Size:</span> <b>{{ $flat->square_feet }} sqft</b></div>
                                                <div class="col-6"><span class="text-muted">Floor:</span> <b>Floor {{ $flat->floor }}</b></div>
                                                <div class="col-6"><span class="text-muted">Occupancy:</span> <span class="badge bg-primary-subtle text-primary text-uppercase">{{ $flat->occupancy_status }}</span></div>
                                            </div>

                                            <!-- Onboard Resident Form if vacant or changing -->
                                            <div class="border rounded-3 p-3 bg-light mb-3">
                                                <h6 class="fw-bold fs-13 mb-2 text-primary"><i class="ri-user-add-line me-1"></i> Resident Onboarding / Assignment</h6>
                                                <form action="{{ route('admin.flats.onboard', $flat) }}" method="POST">
                                                    @csrf
                                                    <div class="mb-2">
                                                        <label class="form-label fs-12 fw-semibold mb-1">Resident Full Name</label>
                                                        <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g. David Vance" required>
                                                    </div>
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-6">
                                                            <label class="form-label fs-12 fw-semibold mb-1">Email Address</label>
                                                            <input type="email" name="email" class="form-control form-control-sm" placeholder="david@example.com" required>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label fs-12 fw-semibold mb-1">Phone Number</label>
                                                            <input type="text" name="phone" class="form-control form-control-sm" placeholder="+1 555-0192" required>
                                                        </div>
                                                    </div>
                                                    <div class="row g-2 mb-3">
                                                        <div class="col-6">
                                                            <label class="form-label fs-12 fw-semibold mb-1">Occupancy Role</label>
                                                            <select name="resident_type" class="form-select form-select-sm" required>
                                                                <option value="owner">Flat Owner</option>
                                                                <option value="tenant">Tenant</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label fs-12 fw-semibold mb-1">Initial Password</label>
                                                            <input type="password" name="password" class="form-control form-control-sm" placeholder="password123">
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                                                        <i class="ri-check-line me-1"></i> Save & Onboard Resident
                                                    </button>
                                                </form>
                                            </div>

                                            <!-- Update Flat Specs -->
                                            <form action="{{ route('admin.flats.update', $flat) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <h6 class="fw-bold fs-13 mb-2"><i class="ri-settings-4-line me-1"></i> Update Flat Specs</h6>
                                                <div class="row g-2 mb-2">
                                                    <div class="col-6">
                                                        <label class="form-label fs-12 mb-1">Unit Type</label>
                                                        <input type="text" name="type" class="form-control form-control-sm" value="{{ $flat->type }}" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label fs-12 mb-1">Square Feet</label>
                                                        <input type="number" name="square_feet" class="form-control form-control-sm" value="{{ $flat->square_feet }}" required>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fs-12 mb-1">Status</label>
                                                    <select name="occupancy_status" class="form-select form-select-sm" required>
                                                        <option value="vacant" {{ $flat->occupancy_status === 'vacant' ? 'selected' : '' }}>Vacant</option>
                                                        <option value="owner_occupied" {{ $flat->occupancy_status === 'owner_occupied' ? 'selected' : '' }}>Owner Occupied</option>
                                                        <option value="tenant_occupied" {{ $flat->occupancy_status === 'tenant_occupied' ? 'selected' : '' }}>Tenant Occupied</option>
                                                    </select>
                                                </div>
                                                <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Update Flat Attributes</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Add Flat Modal -->
<div class="modal fade" id="addFlatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-add-box-line me-1 text-primary"></i> Create Residential Unit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.flats.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Block / Tower <span class="text-danger">*</span></label>
                            <input type="text" name="block" class="form-control" placeholder="e.g. Block A" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Floor Number <span class="text-danger">*</span></label>
                            <input type="number" name="floor" class="form-control" placeholder="e.g. 4" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Flat / Unit Number <span class="text-danger">*</span></label>
                        <input type="text" name="flat_number" class="form-control" placeholder="e.g. A-403" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Flat Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="1BHK">1 BHK</option>
                                <option value="2BHK" selected>2 BHK</option>
                                <option value="3BHK">3 BHK</option>
                                <option value="Penthouse">Penthouse</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Square Feet <span class="text-danger">*</span></label>
                            <input type="number" name="square_feet" class="form-control" value="1250" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Initial Occupancy Status <span class="text-danger">*</span></label>
                        <select name="occupancy_status" class="form-select" required>
                            <option value="vacant" selected>Vacant</option>
                            <option value="owner_occupied">Owner Occupied</option>
                            <option value="tenant_occupied">Tenant Occupied</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">Add Flat</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
