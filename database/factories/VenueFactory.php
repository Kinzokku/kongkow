<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class VenueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'host_id' => User::factory()->host(),
            'name' => fake()->randomElement(['Lucky Tiles', 'Dragon House', 'Rumah Kong', 'Bamboo Club']).' '.fake()->city(),
            'city' => fake()->randomElement(['Jakarta', 'Bandung', 'Surabaya']),
            'address' => fake()->streetAddress(),
            'description' => fake()->sentence(12),
            'open_time' => '10:00',
            'close_time' => '23:00',
            'status' => 'approved',
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => ['status' => 'approved']);
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => 'pending']);
    }
}
