<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'polls' => Poll::active()->count(),
            'votes' => PollOption::sum('votes_count'),
            'users' => User::count(),
        ];

        $featuredPolls = Poll::active()
            ->with('options')
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('stats', 'featuredPolls'));
    }
}
