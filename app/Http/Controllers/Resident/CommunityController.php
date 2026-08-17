<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Notice;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunityController extends Controller
{
    /**
     * Display Society Notice Board
     */
    public function notices(): View
    {
        $notices = Notice::with('author')->latest()->paginate(10);

        return view('resident.community.notices', compact('notices'));
    }

    /**
     * Display Society Guidelines & Bylaws
     */
    public function guidelines(): View
    {
        return view('resident.community.guidelines');
    }

    /**
     * Display Community Polls & Voting Arena
     */
    public function polls(): View
    {
        $user = auth()->user();

        $activePolls = Poll::with(['options.votes', 'votes'])
            ->where('is_active', true)
            ->latest()
            ->get();

        $pastPolls = Poll::with(['options.votes', 'votes'])
            ->where('is_active', false)
            ->latest()
            ->take(5)
            ->get();

        return view('resident.community.polls', compact('activePolls', 'pastPolls', 'user'));
    }

    /**
     * Cast Verified Vote on Community Poll
     */
    public function vote(Request $request, Poll $poll): RedirectResponse
    {
        $user = auth()->user();

        if (! $poll->is_active) {
            return back()->with('error', 'This poll has ended.');
        }

        if ($poll->hasUserVoted($user->id)) {
            return back()->with('info', 'You have already submitted your vote for this poll.');
        }

        $validated = $request->validate([
            'poll_option_id' => ['required', 'exists:poll_options,id'],
        ]);

        $option = PollOption::where('poll_id', $poll->id)->findOrFail($validated['poll_option_id']);

        PollVote::create([
            'poll_id' => $poll->id,
            'poll_option_id' => $option->id,
            'user_id' => $user->id,
        ]);

        $option->increment('votes_count');

        AuditLog::log('cast_poll_vote', 'polls', $poll->id, "Resident {$user->name} cast vote on poll: {$poll->question}");

        return back()->with('success', 'Thank you! Your vote has been securely recorded.');
    }
}
