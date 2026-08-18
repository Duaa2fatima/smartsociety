@extends('layouts.app')

@section('title', 'My Resident Profile & Registered Vehicles')

@section('content')
<div class="row">
    <div class="col-12 mb-3">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Account & Resident Profile</h4>
                <p class="text-muted fs-13 mb-0">Manage your flat association, vehicle registrations, family occupants, and emergency contacts.</p>
            </div>
            <a href="{{ route('society.guidelines') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ri-booklet-line me-1"></i> Society Bylaws
            </a>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Left Column: Personal Information & Flat Details -->
    <div class="col-lg-4">
        <!-- Resident Card -->
        <div class="card card-stat mb-3">
            <div class="card-body text-center p-4">
                <div class="position-relative d-inline-block mb-3">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" id="residentAvatarPreview" class="rounded-circle shadow-sm border border-3 border-primary-subtle object-fit-cover" style="width: 88px; height: 88px;" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3b82f6&color=ffffff&bold=true&size=128'">
                    <label for="profileAvatarInput" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle shadow-sm" style="cursor: pointer; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; transform: translate(10%, 10%);" title="Upload new photo">
                        <i class="ri-camera-fill fs-14"></i>
                    </label>
                </div>
                <h5 class="fw-bold mb-1 heading-font">{{ $user->name }}</h5>
                <span class="badge badge-soft-primary px-3 py-1 rounded-pill text-uppercase fs-12 mb-3">
                    {{ $user->role }} @if($user->resident_type) &bull; {{ $user->resident_type }} @endif
                </span>

                <div class="border-top pt-3 text-start">
                    <div class="d-flex align-items-center justify-content-between py-1.5 fs-13">
                        <span class="text-muted"><i class="ri-home-4-line me-1 text-primary"></i> Flat Assigned:</span>
                        <span class="fw-bold text-dark">{{ $user->flat?->flat_number ?? 'N/A' }} ({{ $user->flat?->block ?? 'General' }})</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-1.5 fs-13">
                        <span class="text-muted"><i class="ri-building-line me-1 text-primary"></i> Flat Type / Size:</span>
                        <span class="fw-semibold text-dark">{{ $user->flat?->type ?? 'N/A' }} ({{ $user->flat?->square_feet ?? '1200' }} sq.ft)</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-1.5 fs-13">
                        <span class="text-muted"><i class="ri-mail-line me-1 text-primary"></i> Email:</span>
                        <span class="text-dark">{{ $user->email }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-1.5 fs-13">
                        <span class="text-muted"><i class="ri-phone-line me-1 text-primary"></i> Phone:</span>
                        <span class="text-dark">{{ $user->phone ?? 'Not provided' }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-1.5 fs-13">
                        <span class="text-muted"><i class="ri-alarm-warning-line me-1 text-danger"></i> SOS Contact:</span>
                        <span class="text-danger fw-semibold">{{ $user->emergency_contact ?? 'Not set' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile Form -->
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-edit-box-line me-1 text-primary"></i> Edit Profile Details</h5>
            </div>
            <div class="card-body p-3">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold"><i class="ri-image-line text-primary me-1"></i> Update Profile Picture</label>
                        <input type="file" id="profileAvatarInput" name="avatar" class="form-control @error('avatar') is-invalid @enderror" accept="image/*" onchange="previewAvatar(this)">
                        <small class="text-muted fs-11 d-block mt-1">Upload JPG, PNG, or WebP photo (Max 5MB)</small>
                        @error('avatar')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="+1 (555) 000-0000">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Emergency SOS Contact (Name & Phone)</label>
                        <input type="text" name="emergency_contact" class="form-control" value="{{ old('emergency_contact', $user->emergency_contact) }}" placeholder="e.g. Spouse (+1 555-987-6543)">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">New Password (leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-sm fw-semibold">
                        <i class="ri-save-line me-1"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Vehicles & Family / Co-occupants -->
    <div class="col-lg-8">

        <!-- Registered Vehicles Section -->
        <div class="card card-stat mb-3">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-car-line me-1 text-primary"></i> Registered Society Vehicles</h5>
                    <small class="text-muted">Cleared for automatic gate RFID & security checkpoint entry.</small>
                </div>
                <button type="button" class="btn btn-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
                    <i class="ri-add-line me-1"></i> Add Vehicle
                </button>
            </div>
            <div class="card-body p-3">
                @if($user->vehicles->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="ri-car-line fs-32 d-block mb-2 text-secondary"></i>
                        <p class="mb-1 fw-semibold">No vehicles registered yet.</p>
                        <small>Add your four-wheelers and two-wheelers for hassle-free gate entry.</small>
                    </div>
                @else
                    <div class="row g-2">
                        @foreach($user->vehicles as $vehicle)
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="p-2 bg-white rounded-circle shadow-sm">
                                            @if($vehicle->vehicle_type === 'car')
                                                <i class="ri-car-fill text-primary fs-20"></i>
                                            @elseif($vehicle->vehicle_type === 'bike')
                                                <i class="ri-motorbike-fill text-warning fs-20"></i>
                                            @elseif($vehicle->vehicle_type === 'ev')
                                                <i class="ri-charging-pile-2-fill text-success fs-20"></i>
                                            @else
                                                <i class="ri-steering-fill text-secondary fs-20"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark">{{ $vehicle->vehicle_number }}</h6>
                                            <small class="text-muted">{{ $vehicle->make_model ?? 'Standard Model' }} &bull; Slot: <span class="badge bg-secondary-subtle text-secondary">{{ $vehicle->parking_slot ?? 'General' }}</span></small>
                                        </div>
                                    </div>
                                    <form action="{{ route('profile.vehicles.delete', $vehicle) }}" method="POST" onsubmit="return confirm('Remove vehicle?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0">
                                            <i class="ri-delete-bin-line fs-18"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Family Members / Co-occupants Section -->
        <div class="card card-stat">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-group-line me-1 text-primary"></i> Family Members & Co-Occupants</h5>
                    <small class="text-muted">Registered residents eligible for society amenity access.</small>
                </div>
                <button type="button" class="btn btn-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addFamilyModal">
                    <i class="ri-user-add-line me-1"></i> Add Occupant
                </button>
            </div>
            <div class="card-body p-3">
                @if($user->familyMembers->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="ri-group-line fs-32 d-block mb-2 text-secondary"></i>
                        <p class="mb-1 fw-semibold">No co-occupants registered.</p>
                        <small>Register family members or tenants residing in your flat.</small>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 fs-13">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Relationship</th>
                                    <th>Contact Phone</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->familyMembers as $member)
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $member->name }}</td>
                                        <td><span class="badge badge-soft-info">{{ $member->relation }}</span></td>
                                        <td>{{ $member->phone ?? 'N/A' }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('profile.family.delete', $member) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove occupant?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0">
                                                    <i class="ri-delete-bin-line fs-16"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

<!-- Add Vehicle Modal -->
<div class="modal fade" id="addVehicleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-car-add-line me-1 text-primary"></i> Register New Vehicle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.vehicles.add') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Vehicle Type <span class="text-danger">*</span></label>
                        <select name="vehicle_type" class="form-select" required>
                            <option value="car">Four Wheeler (Car / SUV / Sedan)</option>
                            <option value="bike">Two Wheeler (Motorcycle / Scooter)</option>
                            <option value="ev">Electric Vehicle (EV)</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">License Plate Number <span class="text-danger">*</span></label>
                        <input type="text" name="vehicle_number" class="form-control" placeholder="e.g. NY-784-KBL" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Make & Model (Color)</label>
                        <input type="text" name="make_model" class="form-control" placeholder="e.g. Tesla Model 3 (Midnight Silver)">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Designated Parking Slot</label>
                        <input type="text" name="parking_slot" class="form-control" placeholder="e.g. P-A402-1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">Register Vehicle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Family Modal -->
<div class="modal fade" id="addFamilyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-user-add-line me-1 text-primary"></i> Add Co-Occupant / Family Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.family.add') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Emily Anderson" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Relationship <span class="text-danger">*</span></label>
                        <select name="relation" class="form-select" required>
                            <option value="Spouse">Spouse</option>
                            <option value="Child">Child / Dependent</option>
                            <option value="Parent">Parent</option>
                            <option value="Sibling">Sibling</option>
                            <option value="Tenant">Tenant / Co-Tenant</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">Save Member</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('residentAvatarPreview');
                if (preview) {
                    preview.src = e.target.result;
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
