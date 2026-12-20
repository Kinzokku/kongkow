<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Venue;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'userCount' => User::count(),
            'venueCount' => Venue::approved()->count(),
            'bookingCount' => Booking::count(),
            'pendingVenues' => Venue::with('host')->where('status', 'pending')->latest()->get(),
        ]);
    }
}
