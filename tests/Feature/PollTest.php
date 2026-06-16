<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PollTest extends TestCase
{
    use DatabaseMigrations;

    public function test_can_list_polls(): void
    {
        $response = $this->get('/polls');

        $response->assertStatus(200);
    }

    public function test_can_create_poll(): void
    {
        $response = $this->post('/polls', [
            'question' => 'Test Question',
            'options' => ['Option 1', 'Option 2'],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_can_view_poll(): void
    {
        $poll = \App\Models\Poll::factory()->create();
        $option = \App\Models\PollOption::factory()->create(['poll_id' => $poll->id]);

        $response = $this->get("/polls/{$poll->id}");

        $response->assertStatus(200);
    }
}
