<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\PollVote;

class PollVoteFactory extends Factory
{
    protected $model = PollVote::class;

    public function definition(): array
    {
        return [
            'poll_id' => null,
            'poll_option_id' => null,
            'voter_ip' => $this->faker->ipv4(),
            'user_id' => null,
        ];
    }
}
