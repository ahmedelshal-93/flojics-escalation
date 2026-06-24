<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Customer;
use App\Models\Agent;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'subject' => $this->faker->sentence(),
            'priority' => $this->faker->randomElement(['low', 'medium', 'high']),
            'status' => $this->faker->randomElement(['open', 'in_progress', 'resolved', 'closed']),
            'user_id' => User::factory(),
            'customer_id' => Customer::factory(),
            'agent_id' => Agent::factory(),
            'escalated_at' => null,
        ];
    }
}