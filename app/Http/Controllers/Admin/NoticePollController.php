<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Notice;
use App\Models\Poll;
use App\Models\PollOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoticePollController extends Controller
{
    /**
     * Notice Board Admin Management
     */
    public function notices(Request $request): View
    {
        $query = Notice::with('author');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $notices = $query->latest()->paginate(10);

        return view('admin.notices.index', compact('notices'));
    }

    /**
     * Store new Notice
     */
    public function storeNotice(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:general,maintenance,event,emergency,rules'],
            'priority' => ['required', 'in:normal,important,urgent'],
            'content' => ['required', 'string'],
            'expires_at' => ['nullable', 'date'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $notice = Notice::create([
            'author_id' => auth()->id(),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'content' => $validated['content'],
            'expires_at' => $validated['expires_at'],
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        AuditLog::log('publish_notice', 'notices', $notice->id, "Published notice: {$notice->title}");

        return back()->with('success', 'Notice published successfully.');
    }

    /**
     * Delete Notice
     */
    public function deleteNotice(Notice $notice): RedirectResponse
    {
        $notice->delete();

        return back()->with('success', 'Notice removed.');
    }

    /**
     * Polls Admin Management
     */
    public function polls(Request $request): View
    {
        $polls = Poll::with(['creator', 'options.votes', 'votes'])->latest()->paginate(10);

        return view('admin.polls.index', compact('polls'));
    }

    /**
     * Store new Poll
     */
    public function storePoll(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'expires_at' => ['nullable', 'date'],
            'options' => ['required', 'array', 'min:2'],
            'options.*' => ['required', 'string', 'max:255'],
        ]);

        $poll = Poll::create([
            'creator_id' => auth()->id(),
            'question' => $validated['question'],
            'description' => $validated['description'],
            'expires_at' => $validated['expires_at'],
            'is_active' => true,
        ]);

        foreach ($validated['options'] as $optText) {
            if (! empty(trim($optText))) {
                PollOption::create([
                    'poll_id' => $poll->id,
                    'option_text' => trim($optText),
                ]);
            }
        }

        AuditLog::log('create_poll', 'polls', $poll->id, "Created poll: {$poll->question}");

        return back()->with('success', 'Community poll launched successfully.');
    }

    /**
     * Toggle poll status
     */
    public function togglePoll(Poll $poll): RedirectResponse
    {
        $poll->is_active = ! $poll->is_active;
        $poll->save();

        return back()->with('success', 'Poll status changed to '.($poll->is_active ? 'Active' : 'Closed').'.');
    }
}
