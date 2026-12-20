<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\MahjongTable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => Booking::generateCode(),
            'user_id' => User::factory(),
            'mahjong_table_id' => MahjongTable::factory(),
            'date' => now()->addDay()->toDateString(),
            'start_time' => '17:00',
            'end_time' => '19:00',
            'hours' => 2,
            'total_price' => 100000,
            'status' => 'pending_payment',
            'is_open_play' => false,
        ];
    }
}
