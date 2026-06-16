<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class PollModelTest extends TestCase
{
    use DatabaseMigrations;

    public function test_poll_can_be_created(): void
    {
        $poll = \App\Models\Poll::factory()->create();

        $this->assertDatabaseHas('polls', [
            'id' => $poll->id,
            'question' => $poll->question,
            'is_active' => true,
        ]);
    }

    public function test_poll_has_options(): void
    {
        $poll = \App\Models\Poll::factory()
            ->has(\App\Models\PollOption::factory()->count(3), 'options')
            ->create();

        $this->assertCount(3, $poll->options);
    }

    public function test_poll_option_has_votes(): void
    {
        $poll = \App\Models\Poll::factory()
            ->has(\App\Models\PollOption::factory()->count(2), 'options')
            ->create();

        $poll->options->each(function ($option) {
            $option->votes_count = 5;
            $option->save();
        });

        $this->assertEquals(10, $poll->options->sum('votes_count'));
    }

    public function test_user_model_has_role_methods(): void
    {
        $user = \App\Models\User::factory()->create(['role' => 'student']);

        $this->assertTrue($user->isStudent());
        $this->assertFalse($user->isCompany());
        $this->assertFalse($user->isAdmin());

        $this->assertTrue($user->hasRole('student'));
        $this->assertFalse($user->hasRole('company'));
        $this->assertFalse($user->hasRole('admin'));
    }
}
