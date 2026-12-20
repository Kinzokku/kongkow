<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

// Pembayaran SIMULASI: tidak ada uang sungguhan / payment gateway.
// User memilih metode lalu klik Bayar, dan booking langsung lunas.
class PaymentController extends Controller
{
    public function create(Booking $booking)
    {
        Gate::authorize('view', $booking);

        if ($booking->status !== 'pending_payment') {
            return redirect()->route('bookings.show', $booking);
        }
        $booking->load('table.venue');

        return view('player.payments.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        Gate::authorize('view', $booking);

        if ($booking->status !== 'pending_payment') {
            return redirect()->route('bookings.show', $booking)->with('error', __('This booking cannot be paid.'));
        }

        $data = $request->validate(['method' => 'required|in:qris,virtual_account,ewallet']);

        DB::transaction(function () use ($booking, $data) {
            $booking->payment()->create([
                'method' => $data['method'],
                'amount' => $booking->total_price,
                'reference' => 'PAY-'.strtoupper(Str::random(10)),
                'paid_at' => now(),
            ]);
            $booking->update(['status' => 'paid']);
        });

        return redirect()->route('bookings.show', $booking)->with('success', __('Payment successful! See you at the table.'));
    }
}
