@extends('layouts.app')

@section('title', 'Community Polls & Digital Voting')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Community Polling & Voting Results</h4>
                <p class="text-muted fs-13 mb-0">Create democratic society polls, track live resident voting percentages, and finalize decisions.</p>
            </div>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createPollModal">
                <i class="ri-add-line me-1"></i> Launch New Community Poll
            </button>
        </div>
    </div>
</div>

<div class="row g-4">
    @forelse($polls as $poll)
        @php
            $totalVotes = $poll->total_votes;
        @endphp
        <div class="col-lg-6">
            <div class="card card-stat h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="badge {{ $poll->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }} text-uppercase fs-11">
                            {{ $poll->is_active ? 'Active Voting' : 'Closed Poll' }}
                        </span>
                        @if($poll->expires_at)
                            <small class="text-muted ms-2">Expires: {{ $poll->expires_at->format('M d, Y') }}</small>
                        @endif
                    </div>
                    <form action="{{ route('admin.polls.toggle', $poll) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2 fs-12">
                            {{ $poll->is_active ? 'Close Poll' : 'Re-open' }}
                        </button>
                    </form>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold fs-16 text-dark mb-2 heading-font">{{ $poll->question }}</h5>
                    @if($poll->description)
                        <p class="text-muted fs-13 mb-3">{{ $poll->description }}</p>
                    @endif

                    <!-- Poll Results Bars -->
                    <div class="space-y-3 my-3">
                        @foreach($poll->options as $opt)
                            @php
                                $votesCount = $opt->votes->count();
                                $pct = $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100, 1) : 0;
                            @endphp
                            <div class="mb-3">
                                <div class="d-flex align-items-center justify-content-between fs-13 mb-1">
                                    <span class="fw-semibold text-dark">{{ $opt->option_text }}</span>
                                    <span class="fw-bold text-primary">{{ $pct }}% <small class="text-muted fw-normal">({{ $votesCount }} votes)</small></span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $pct }}%" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-top pt-3 d-flex align-items-center justify-content-between fs-12 text-muted">
                        <span><i class="ri-user-voice-line"></i> Total Votes Cast: <b>{{ $totalVotes }}</b></span>
                        <span>Created by {{ $poll->creator?->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="ri-survey-line fs-36 d-block mb-2 text-secondary"></i>
            <h5>No polls created yet</h5>
            <p class="fs-13">Create your first poll to gather resident opinions on society improvements.</p>
        </div>
    @endforelse
</div>

<!-- Create Poll Modal -->
<div class="modal fade" id="createPollModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-vote-line me-1 text-primary"></i> Create Community Poll</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.polls.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Poll Question <span class="text-danger">*</span></label>
                        <input type="text" name="question" class="form-control" placeholder="e.g. Should we install EV charging stations in Basement 2?" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Description / Context</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Provide background rationale for the question..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Poll Expiry Date</label>
                        <input type="date" name="expires_at" class="form-control" value="{{ now()->addDays(14)->toDateString() }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Voting Options (Minimum 2) <span class="text-danger">*</span></label>
                        <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 1: Yes, approve immediately" required>
                        <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 2: No, postpone to next AGM" required>
                        <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 3 (Optional): Need more cost details">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">Launch Community Poll</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
