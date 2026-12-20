<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Main berikutnya: booking aktif paling dekat
        $next = $user->bookings()
            ->with('table.venue')
            ->whereIn('status', ['pending_payment', 'paid'])
            ->whereDate('date', '>=', today())
            ->orderBy('date')->orderBy('start_time')
            ->first();

        // Pengingat booking yang belum dibayar
        $unpaid = $user->bookings()
            ->where('status', 'pending_payment')
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->get();

        // Main Bareng yang aku ikuti / tunggu (yang status waitlist perlu upload bukti bayar)
        $myRequests = $user->joinedOpenPlays()
            ->with('table.venue')
            ->wherePivot('status', '!=', 'rejected')
            ->whereDate('date', '>=', today())
            ->orderBy('date')->orderBy('start_time')
            ->take(3)->get();

        // Meja dari pemain lain yang masih cari pemain
        $openPlays = Booking::with('table.venue', 'participants')
            ->where('is_open_play', true)
            ->where('user_id', '!=', $user->id)
            ->whereNotIn('id', $user->joinedOpenPlays()->pluck('bookings.id'))
            ->whereIn('status', ['pending_payment', 'paid'])
            ->whereDate('date', '>=', today())
            ->orderBy('date')->orderBy('start_time')
            ->take(3)->get();

        return view('player.dashboard', compact('next', 'unpaid', 'myRequests', 'openPlays'));
    }
}
