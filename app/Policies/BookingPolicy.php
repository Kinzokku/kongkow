<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    // Hanya pemilik booking: lihat, bayar, batal, ulasan, atur Main Bareng
    public function view(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id;
    }

    // Host hanya boleh mengelola booking di venue miliknya
    public function manage(User $user, Booking $booking): bool
    {
        return $booking->table->venue->host_id === $user->id;
    }
}
