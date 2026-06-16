<?php

namespace App\Livewire;

use App\Models\Poll;
use Livewire\Component;

class PollList extends Component
{
    public function render()
    {
        $polls = Poll::active()
            ->with('options')
            ->latest()
            ->get()
            ->map(function ($poll) {
                $poll->total_votes = $poll->options->sum('votes_count');

                return $poll;
            });

        return view('livewire.poll-list', ['polls' => $polls]);
    }
}
