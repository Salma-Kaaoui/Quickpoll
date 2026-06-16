<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Poll;

class PollSeeder extends Seeder
{
    public function run(): void
    {
        Poll::create([
            'question' => 'What is your favorite programming language?',
            'is_active' => true,
        ])->options()->createMany([
            ['text' => 'PHP'],
            ['text' => 'JavaScript'],
            ['text' => 'Python'],
            ['text' => 'Java'],
            ['text' => 'TypeScript'],
        ]);

        Poll::create([
            'question' => 'Which frontend framework do you prefer?',
            'is_active' => true,
        ])->options()->createMany([
            ['text' => 'React'],
            ['text' => 'Vue.js'],
            ['text' => 'Angular'],
            ['text' => 'Svelte'],
        ]);

        Poll::create([
            'question' => 'What type of projects do you enjoy working on?',
            'is_active' => true,
        ])->options()->createMany([
            ['text' => 'Web Applications'],
            ['text' => 'Mobile Apps'],
            ['text' => 'APIs/Backend Services'],
            ['text' => 'Desktop Applications'],
        ]);
    }
}
