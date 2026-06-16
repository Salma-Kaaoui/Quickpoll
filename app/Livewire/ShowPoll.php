<?php

namespace App\Livewire;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ShowPoll extends Component
{
    public Poll $poll;

    public $hasVoted = false;

    public $totalVotes = 0;

    public $selectedOption = null;

    public $showResults = false;

    protected $listeners = ['pollUpdated' => '$refresh'];

    public function mount(Poll $poll)
    {
        $this->poll = $poll->load('options');
        $this->checkVote();
        $this->refreshCounts();
    }

    public function vote($optionId)
    {
        if ($this->hasVoted || ! $this->poll->is_active) {
            return;
        }

        $option = PollOption::where('id', $optionId)
            ->where('poll_id', $this->poll->id)
            ->first();

        if (! $option) {
            return;
        }

        DB::transaction(function () use ($option) {
            $option->incrementVote();

            PollVote::create([
                'poll_id' => $this->poll->id,
                'poll_option_id' => $option->id,
                'voter_ip' => request()->ip(),
                'user_id' => auth()->id(),
            ]);
        });

        $this->hasVoted = true;
        $this->selectedOption = $optionId;
        $this->showResults = true;
        $this->refreshCounts();
    }

    public function refreshCounts()
    {
        $this->poll->load('options');
        $this->totalVotes = $this->poll->options->sum('votes_count');
    }

    private function checkVote()
    {
        if (auth()->check()) {
            $this->hasVoted = $this->poll->votes()
                ->where('user_id', auth()->id())
                ->exists();
        } else {
            $this->hasVoted = $this->poll->votes()
                ->where('voter_ip', request()->ip())
                ->exists();
        }

        if ($this->hasVoted) {
            $this->showResults = true;
        }
    }

    public function getPercentage($optionId): float
    {
        if ($this->totalVotes === 0) {
            return 0;
        }

        $option = $this->poll->options->firstWhere('id', $optionId);

        return $option ? round(($option->votes_count / $this->totalVotes) * 100, 1) : 0;
    }

    public function render()
    {
        return view('livewire.show-poll');
    }
}
