<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PollController extends Controller
{
    public function index()
    {
        $polls = Poll::active()->with('options')->latest()->paginate(10);

        return view('polls.index', compact('polls'));
    }

    public function create()
    {
        return view('polls.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'options' => 'required|array|min:2|max:10',
            'options.*' => 'required|string|max:255|distinct',
        ]);

        $poll = Poll::create([
            'question' => $validated['question'],
            'is_active' => true,
            'user_id' => auth()->id(),
        ]);

        foreach ($validated['options'] as $optionText) {
            $poll->options()->create(['text' => $optionText]);
        }

        return redirect()->route('polls.show', $poll)
            ->with('success', 'Poll created successfully!');
    }

    public function show(Poll $poll)
    {
        $poll->load('options');
        $hasVoted = $this->hasUserVoted($poll);
        $totalVotes = $poll->options->sum('votes_count');

        return view('polls.show', compact('poll', 'hasVoted', 'totalVotes'));
    }

    public function vote(Request $request, Poll $poll)
    {
        if (! $poll->is_active) {
            return back()->withErrors(['poll' => 'This poll is no longer active.']);
        }

        if ($this->hasUserVoted($poll)) {
            return back()->withErrors(['vote' => 'You have already voted for this poll.']);
        }

        $validated = $request->validate([
            'option_id' => ['required', Rule::exists('poll_options', 'id')->where('poll_id', $poll->id)],
        ]);

        DB::transaction(function () use ($poll, $validated, $request) {
            $option = PollOption::findOrFail($validated['option_id']);
            $option->incrementVote();

            PollVote::create([
                'poll_id' => $poll->id,
                'poll_option_id' => $option->id,
                'voter_ip' => $request->ip(),
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->route('polls.show', $poll)
            ->with('success', 'Your vote has been recorded!');
    }

    public function results(Poll $poll)
    {
        $poll->load('options');
        $totalVotes = $poll->options->sum('votes_count');

        return view('polls.results', compact('poll', 'totalVotes'));
    }

    private function hasUserVoted(Poll $poll): bool
    {
        if (auth()->check()) {
            return $poll->votes()->where('user_id', auth()->id())->exists();
        }

        return $poll->votes()->where('voter_ip', request()->ip())->exists();
    }
}
