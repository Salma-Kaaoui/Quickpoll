<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('polls', PollController::class)->only(['index', 'create', 'store', 'show']);
Route::post('polls/{poll}/vote', [PollController::class, 'vote'])->name('polls.vote');
Route::get('polls/{poll}/results', [PollController::class, 'results'])->name('polls.results');

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
