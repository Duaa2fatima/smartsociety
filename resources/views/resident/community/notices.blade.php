@extends('layouts.app')

@section('title', 'Society Circulars & Notice Board')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <h4 class="page-title fw-bold heading-font mb-1">Official Society Notice Board</h4>
        <p class="text-muted fs-13 mb-0">Stay informed on scheduled maintenance, festive celebrations, management circulars, and executive committee updates.</p>
    </div>
</div>

<div class="row g-4">
    @forelse($notices as $notice)
        @php
            $priorityBadge = match($notice->priority) {
                'urgent' => 'badge-soft-danger pulse-siren',
                'important' => 'badge-soft-warning',
                default => 'badge-soft-info'
            };
        @endphp
        <div class="col-md-6">
            <div class="card card-stat h-100 bg-white {{ $notice->is_pinned ? 'border-warning border-2' : '' }}">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <span class="badge {{ $priorityBadge }} text-uppercase fs-11">{{ $notice->priority }}</span>
                    <div class="d-flex align-items-center gap-1">
                        @if($notice->is_pinned)
                            <span class="badge bg-warning-subtle text-warning"><i class="ri-pushpin-2-fill"></i> Pinned</span>
                        @endif
                        <span class="badge bg-light text-muted text-capitalize">{{ $notice->category }}</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-2 heading-font fs-16">{{ $notice->title }}</h5>
                    <p class="text-muted fs-14 mb-4" style="line-height: 1.6;">{{ $notice->content }}</p>

                    <div class="border-top pt-3 d-flex align-items-center justify-content-between fs-12 text-muted">
                        <span><i class="ri-admin-line text-primary me-1"></i> {{ $notice->author?->name ?? 'Society Administration' }}</span>
                        <span><i class="ri-calendar-line me-1"></i> {{ $notice->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="ri-notification-off-line fs-40 d-block mb-2 text-secondary"></i>
            <h5>No notices published</h5>
        </div>
    @endforelse
</div>

@if($notices->hasPages())
    <div class="mt-4">
        {{ $notices->links() }}
    </div>
@endif
@endsection
