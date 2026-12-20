<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $venueCount = auth()->user()->venues()->count();

        $todayCount = $this->myBookings()->active()->whereDate('date', today())->count();

        // Pendapatan bulan ini dari booking yang sudah dibayar
        $revenue = $this->myBookings()
            ->whereIn('status', ['paid', 'checked_in', 'completed'])
            ->whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total_price');

        // Booking yang perlu ditangani: sudah dibayar / sedang main, mulai hari ini
        $needAction = $this->myBookings()->whereIn('status', ['paid', 'checked_in'])->whereDate('date', '>=', today());
        $actionCount = $needAction->count();
        $bookings = $needAction->with('user', 'table.venue')->orderBy('date')->orderBy('start_time')->take(10)->get();

        return view('host.dashboard', compact('venueCount', 'todayCount', 'revenue', 'actionCount', 'bookings'));
    }

    // Semua booking di venue milik host yang sedang login
    private function myBookings()
    {
        return Booking::whereHas('table.venue', function ($venue) {
            $venue->where('host_id', auth()->id());
        });
    }
}
