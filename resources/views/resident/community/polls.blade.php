@extends('layouts.app')

@section('title', 'Community Polls & Resident Voting')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <h4 class="page-title fw-bold heading-font mb-1">Community Polling & Voting Arena</h4>
        <p class="text-muted fs-13 mb-0">Cast your verified vote on upcoming society infrastructure projects, amenity upgrades, and budget allocations.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Active Polls -->
    <div class="col-12">
        <h5 class="fw-bold mb-3 heading-font text-dark"><i class="ri-vote-fill text-primary me-1"></i> Active Community Polls</h5>
        @forelse($activePolls as $poll)
            @php
                $userVoted = $poll->hasUserVoted($user->id);
                $totalVotes = $poll->total_votes;
            @endphp
            <div class="card card-stat mb-3 border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="badge badge-soft-success text-uppercase fs-11 me-2">Open For Voting</span>
                        @if($poll->expires_at)
                            <small class="text-muted"><i class="ri-time-line"></i> Deadline: <b>{{ $poll->expires_at->format('M d, Y') }}</b></small>
                        @endif
                    </div>
                    <span class="badge bg-light text-secondary border">{{ $totalVotes }} Total Resident Votes</span>
                </div>
                <div class="card-body p-4">
                    <h4 class="fw-bold text-dark mb-2 heading-font">{{ $poll->question }}</h4>
                    @if($poll->description)
                        <p class="text-muted fs-14 mb-4">{{ $poll->description }}</p>
                    @endif

                    @if($userVoted)
                        <div class="alert alert-success py-2 fs-13 mb-4 d-flex align-items-center gap-2">
                            <i class="ri-checkbox-circle-fill fs-18"></i>
                            <div>Your vote has been counted in the society tally! Live vote distribution:</div>
                        </div>

                        <!-- Live Percentage Progress Bars -->
                        <div class="space-y-3">
                            @foreach($poll->options as $opt)
                                @php
                                    $votesCount = $opt->votes->count();
                                    $pct = $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100, 1) : 0;
                                    $isMyPick = $opt->votes->where('user_id', $user->id)->isNotEmpty();
                                @endphp
                                <div class="p-3 rounded-3 border mb-2 {{ $isMyPick ? 'bg-primary-subtle border-primary' : 'bg-light' }}">
                                    <div class="d-flex align-items-center justify-content-between fs-13 mb-1.5">
                                        <span class="fw-bold {{ $isMyPick ? 'text-primary' : 'text-dark' }}">
                                            @if($isMyPick) <i class="ri-check-line text-primary me-1"></i> @endif {{ $opt->option_text }}
                                        </span>
                                        <span class="fw-bold fs-14 text-dark">{{ $pct }}% <small class="text-muted fw-normal">({{ $votesCount }})</small></span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar {{ $isMyPick ? 'bg-primary' : 'bg-secondary' }}" role="progressbar" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Voting Form -->
                        <form action="{{ route('resident.polls.vote', $poll) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                @foreach($poll->options as $opt)
                                    <div class="p-3 border rounded-3 mb-2 bg-light d-flex align-items-center gap-2 option-box">
                                        <input class="form-check-input mt-0 fs-16" type="radio" name="poll_option_id" id="opt{{ $opt->id }}" value="{{ $opt->id }}" required>
                                        <label class="form-check-label text-dark fw-semibold fs-14 flex-grow-1 cursor-pointer" for="opt{{ $opt->id }}">
                                            {{ $opt->option_text }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <button type="submit" class="btn btn-primary fw-semibold px-4 rounded-pill shadow-xs">
                                <i class="ri-check-line me-1"></i> Submit My Vote
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted card card-stat p-5">
                <i class="ri-survey-line fs-36 d-block mb-2 text-secondary"></i>
                <h5>No active community polls</h5>
                <p class="fs-13">New poll questions will appear here when the management committee opens public voting.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
