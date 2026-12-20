<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        // Hanya booking di venue milik host yang login
        $query = Booking::with(['user', 'table.venue'])->whereHas('table.venue', function ($venue) {
            $venue->where('host_id', auth()->id());
        });
        if ($request->date) {
            $query->whereDate('date', $request->date);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $bookings = $query->orderByDesc('date')->orderBy('start_time')->paginate(15)->withQueryString();

        return view('host.bookings.index', compact('bookings'));
    }

    // Ubah status: paid -> checked_in -> completed
    public function updateStatus(Request $request, Booking $booking)
    {
        Gate::authorize('manage', $booking);

        $request->validate(['status' => 'required|in:checked_in,completed']);

        // Harus berurutan: paid -> checked_in -> completed
        if ($booking->status == 'paid' && $request->status == 'checked_in') {
            $booking->update(['status' => 'checked_in']);
        } elseif ($booking->status == 'checked_in' && $request->status == 'completed') {
            $booking->update(['status' => 'completed']);
        } else {
            return back()->with('error', __('This booking status cannot be changed that way.'));
        }

        return back()->with('success', __('Booking status updated.'));
    }
}
