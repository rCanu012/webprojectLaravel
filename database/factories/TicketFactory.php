<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'project_id' => Project::factory(),
            'name' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(['waiting', 'in progress', 'finished']),
            'priority' => fake()->randomElement(['normal', 'urgent']),
            'type' => fake()->randomElement(['included', 'billable']),
        ];
    }
}
