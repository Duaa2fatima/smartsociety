@extends('layouts.app')

@section('title', 'Society Notice Board & Announcements')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Notice Board & Official Broadcasts</h4>
                <p class="text-muted fs-13 mb-0">Publish official circulars, maintenance announcements, guidelines, and event calendars.</p>
            </div>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#publishNoticeModal">
                <i class="ri-megaphone-line me-1"></i> Publish New Circular
            </button>
        </div>
    </div>
</div>

<div class="row g-3">
    @forelse($notices as $notice)
        @php
            $priorityBadge = match($notice->priority) {
                'urgent' => 'badge-soft-danger pulse-siren',
                'important' => 'badge-soft-warning',
                default => 'badge-soft-info'
            };
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card card-stat h-100">
                <div class="card-header bg-white border-bottom py-2.5 d-flex align-items-center justify-content-between">
                    <span class="badge {{ $priorityBadge }} text-uppercase fs-11">{{ $notice->priority }}</span>
                    <div class="d-flex align-items-center gap-1">
                        @if($notice->is_pinned)
                            <span class="badge bg-warning-subtle text-warning"><i class="ri-pushpin-2-fill"></i> Pinned</span>
                        @endif
                        <span class="badge bg-light text-muted text-capitalize">{{ $notice->category }}</span>
                    </div>
                </div>
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="fw-bold fs-15 text-dark mb-2">{{ $notice->title }}</h5>
                        <p class="text-muted fs-13 mb-3">{{ $notice->content }}</p>
                    </div>

                    <div class="border-top pt-2 d-flex align-items-center justify-content-between fs-12 text-muted mt-2">
                        <span><i class="ri-user-3-line"></i> {{ $notice->author?->name ?? 'Admin' }} &bull; {{ $notice->created_at->format('M d, Y') }}</span>
                        <form action="{{ route('admin.notices.delete', $notice) }}" method="POST" onsubmit="return confirm('Remove this notice?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link text-danger p-0">
                                <i class="ri-delete-bin-line fs-16"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="ri-notification-off-line fs-36 d-block mb-2 text-secondary"></i>
            <h5>No notices published yet</h5>
        </div>
    @endforelse
</div>

<!-- Publish Notice Modal -->
<div class="modal fade" id="publishNoticeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-megaphone-line me-1 text-primary"></i> Publish Society Circular</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.notices.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Circular Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Scheduled Water Tank Cleaning on Saturday" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="general">General Notice</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="event">Community Event</option>
                                <option value="rules">Bylaws & Rules</option>
                                <option value="emergency">Emergency</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Priority Level <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select" required>
                                <option value="normal">Normal</option>
                                <option value="important">Important</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Circular Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="4" placeholder="Enter detailed announcement message..." required></textarea>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Expiry Date</label>
                            <input type="date" name="expires_at" class="form-control">
                        </div>
                        <div class="col-6 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_pinned" id="is_pinned" value="1">
                                <label class="form-check-label fs-13 fw-semibold" for="is_pinned">Pin to Top of Feed</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">Publish Notice</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
