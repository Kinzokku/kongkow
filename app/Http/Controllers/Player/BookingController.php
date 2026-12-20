<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\MahjongTable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $tab = $request->query('tab', 'all');

        // Filter sesuai tab yang dipilih
        $query = $user->bookings()->with('table.venue');
        if ($tab == 'unpaid') {
            $query->where('status', 'pending_payment');
        } elseif ($tab == 'paid') {
            $query->whereIn('status', ['paid', 'checked_in']);
        } elseif ($tab == 'completed') {
            $query->where('status', 'completed');
        } elseif ($tab == 'cancelled') {
            $query->where('status', 'cancelled');
        }

        $bookings = $query->orderBy('date', 'desc')->orderBy('start_time', 'desc')->paginate(10)->withQueryString();

        // Jumlah booking di tiap tab
        $tabCounts = [
            'all' => $user->bookings()->count(),
            'unpaid' => $user->bookings()->where('status', 'pending_payment')->count(),
            'paid' => $user->bookings()->whereIn('status', ['paid', 'checked_in'])->count(),
            'completed' => $user->bookings()->where('status', 'completed')->count(),
            'cancelled' => $user->bookings()->where('status', 'cancelled')->count(),
        ];

        return view('player.bookings.index', compact('bookings', 'tab', 'tabCounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahjong_table_id' => 'required|exists:mahjong_tables,id',
            'date' => 'required|date_format:Y-m-d|after_or_equal:today|before_or_equal:'.today()->addDays(13)->toDateString(),
            'start_time' => ['required', 'regex:/^([01][0-9]|2[0-3]):00$/'], // harus jam penuh, mis. 17:00
            'hours' => 'required|integer|min:1|max:6',
        ], [
            'start_time.regex' => __('Start time must be on the hour (e.g. 17:00).'),
        ]);

        $table = MahjongTable::with('venue')->find($request->mahjong_table_id);
        $venue = $table->venue;

        // Jam selesai = jam mulai + durasi, mis. 17:00 + 2 jam = 19:00
        $start = $request->start_time;
        $endHour = (int) $start + $request->hours;
        $end = ($endHour < 10 ? '0'.$endHour : $endHour).':00';

        // Cek aturan booking satu per satu
        if (! $table->is_active || $venue->status != 'approved') {
            return back()->withInput()->withErrors(['mahjong_table_id' => __('This table is not available for booking.')]);
        }
        if ($start < $venue->openHour() || $end > $venue->closeHour()) {
            return back()->withInput()->withErrors(['start_time' => __('Booking must be within opening hours (:open–:close).', ['open' => $venue->openHour(), 'close' => $venue->closeHour()])]);
        }
        if (Carbon::parse($request->date.' '.$start)->lte(now())) {
            return back()->withInput()->withErrors(['start_time' => __('That time has already passed.')]);
        }
        if (! $table->isAvailable($request->date, $start, $end)) {
            return back()->withInput()->withErrors(['start_time' => __('This table is already booked at that time. Please choose another time.')]);
        }

        $booking = Booking::create([
            'code' => Booking::generateCode(),
            'user_id' => auth()->id(),
            'mahjong_table_id' => $table->id,
            'date' => $request->date,
            'start_time' => $start,
            'end_time' => $end,
            'hours' => $request->hours,
            'total_price' => $table->price_per_hour * $request->hours,
            'status' => 'pending_payment',
            'is_open_play' => $request->boolean('is_open_play'),
        ]);

        return redirect()->route('payments.create', $booking)->with('success', __('Booking created! Please complete the payment.'));
    }

    public function show(Booking $booking)
    {
        Gate::authorize('view', $booking);
        $booking->load('table.venue', 'payment', 'participants', 'review');

        return view('player.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        Gate::authorize('view', $booking);

        // Yang sudah dibayar tidak bisa dibatalkan (tidak ada refund)
        if ($booking->status !== 'pending_payment') {
            return back()->with('error', __('Only unpaid bookings can be cancelled.'));
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', __('Booking cancelled.'));
    }
}
