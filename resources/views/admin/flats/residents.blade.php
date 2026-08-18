@extends('layouts.app')

@section('title', 'Resident Directory & Flat Owners')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Society Resident Directory</h4>
                <p class="text-muted fs-13 mb-0">Master register of flat owners, tenants, registered vehicles, and family occupants.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.flats') }}" class="btn btn-outline-primary btn-sm">
                    <i class="ri-layout-grid-line me-1"></i> Occupancy Matrix
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card card-stat mb-3">
    <div class="card-body p-3">
        <form action="{{ route('admin.residents') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="ri-search-line text-muted"></i></span>
                    <input type="search" name="search" class="form-control border-start-0" placeholder="Search by resident name, email, phone, or flat number..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">Search Residents</button>
                @if(request('search'))
                    <a href="{{ route('admin.residents') }}" class="btn btn-light btn-sm"><i class="ri-close-line"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Residents Table Card -->
<div class="card card-stat">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr>
                        <th>Resident</th>
                        <th>Flat Number</th>
                        <th>Occupancy Role</th>
                        <th>Phone / Emergency</th>
                        <th>Vehicles</th>
                        <th>Family Members</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($residents as $res)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $res->avatar_url }}" alt="{{ $res->name }}" class="rounded-circle border border-primary-subtle object-fit-cover shadow-xs" width="38" height="38" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($res->name) }}&background=3b82f6&color=ffffff&bold=true&size=128'">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $res->name }}</div>
                                        <small class="text-muted">{{ $res->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-dark fw-bold fs-12">
                                    {{ $res->flat?->flat_number ?? 'Unassigned' }}
                                </span>
                                <small class="d-block text-muted">{{ $res->flat?->block }}</small>
                            </td>
                            <td>
                                <span class="badge badge-soft-primary text-uppercase">{{ $res->resident_type ?? 'Resident' }}</span>
                            </td>
                            <td>
                                <div>{{ $res->phone ?? 'N/A' }}</div>
                                <small class="text-danger"><i class="ri-alarm-warning-line"></i> {{ $res->emergency_contact ?? 'None' }}</small>
                            </td>
                            <td>
                                @if($res->vehicles->isNotEmpty())
                                    @foreach($res->vehicles as $v)
                                        <span class="badge bg-light text-dark border me-1 mb-1">
                                            <i class="ri-car-fill text-primary"></i> {{ $v->vehicle_number }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-muted fs-12">None</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border">{{ $res->familyMembers->count() }} registered</span>
                            </td>
                            <td>
                                <span class="badge badge-soft-success"><i class="ri-checkbox-circle-fill me-1"></i> Active</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No resident records found matching criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($residents->hasPages())
        <div class="card-footer bg-white border-top p-3">
            {{ $residents->links() }}
        </div>
    @endif
</div>
@endsection
