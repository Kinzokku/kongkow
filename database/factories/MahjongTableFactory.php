<?php

namespace Database\Factories;

use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

class MahjongTableFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['regular', 'vip']);

        return [
            'venue_id' => Venue::factory(),
            'name' => ($type === 'vip' ? 'VIP ' : 'Meja ').fake()->numberBetween(1, 20),
            'type' => $type,
            'price_per_hour' => $type === 'vip' ? 80000 : 50000,
            'is_active' => true,
        ];
    }
}
