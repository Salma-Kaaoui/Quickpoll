<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollVote;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'student') {
            $userPolls = Poll::where('user_id', $user->id)->latest()->take(5)->get();
            $pollsCount = Poll::where('user_id', $user->id)->count();
            $votesCount = PollVote::where('user_id', $user->id)->count();
            $favoritesCount = 0; // TODO: implement favorites

            return view('student.dashboard', compact('user', 'userPolls', 'pollsCount', 'votesCount', 'favoritesCount'));
        } elseif ($user->role === 'company') {
            $userPolls = Poll::where('user_id', $user->id)->latest()->take(5)->get();
            $pollsCount = Poll::where('user_id', $user->id)->count();
            $totalVotes = PollVote::whereHas('poll', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
            $activePollsCount = Poll::where('user_id', $user->id)->where('is_active', true)->count();

            return view('company.dashboard', compact('user', 'userPolls', 'pollsCount', 'totalVotes', 'activePollsCount'));
        } elseif ($user->role === 'admin') {
            $totalUsers = User::count();
            $totalPolls = Poll::count();
            $totalVotes = PollVote::count();
            $activePolls = Poll::where('is_active', true)->count();
            $recentUsers = User::latest()->take(5)->get();
            $recentPolls = Poll::with('user')->latest()->take(5)->get();

            return view('admin.dashboard', compact('user', 'totalUsers', 'totalPolls', 'totalVotes', 'activePolls', 'recentUsers', 'recentPolls'));
        }

        return redirect()->route('dashboard');
    }
}
