<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Venue;

class VenuePolicy
{
    // Host hanya boleh mengelola venue miliknya sendiri
    public function manage(User $user, Venue $venue): bool
    {
        return $venue->host_id === $user->id;
    }
}
