<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class VenueController extends Controller
{
    public function home()
    {
        $venues = Venue::approved()
            ->withMin('tables', 'price_per_hour')
            ->withAvg('reviews', 'rating')
            ->latest()->take(6)->get();
        $cities = $this->cities();

        return view('home', compact('venues', 'cities'));
    }

    public function index(Request $request)
    {
        $venues = Venue::approved()
            ->withMin('tables', 'price_per_hour')
            ->withAvg('reviews', 'rating')
            ->withCount('bookings');

        if ($request->city) {
            $venues->where('city', $request->city);
        }
        if ($request->q) {
            $venues->where('name', 'like', '%'.$request->q.'%');
        }
        // Filter harga: venue yang punya minimal 1 meja di rentang harga
        if ($request->min_price) {
            $venues->whereHas('tables', function ($table) use ($request) {
                $table->where('is_active', true)->where('price_per_hour', '>=', $request->min_price);
            });
        }
        if ($request->max_price) {
            $venues->whereHas('tables', function ($table) use ($request) {
                $table->where('is_active', true)->where('price_per_hour', '<=', $request->max_price);
            });
        }

        // Urutan
        if ($request->sort == 'cheapest') {
            $venues->orderBy('tables_min_price_per_hour');
        } elseif ($request->sort == 'priciest') {
            $venues->orderBy('tables_min_price_per_hour', 'desc');
        } elseif ($request->sort == 'rating') {
            $venues->orderBy('reviews_avg_rating', 'desc');
        } else {
            $venues->orderBy('bookings_count', 'desc'); // terpopuler
        }

        $venues = $venues->paginate(9)->withQueryString();
        $cities = $this->cities();

        return view('venues.index', compact('venues', 'cities'));
    }

    public function show(Request $request, Venue $venue)
    {
        abort_unless($venue->status === 'approved', 404);

        // Tanggal yang dilihat: dari ?date=, default hari ini, maksimal 14 hari (sama dengan strip tanggal)
        $date = today();
        if ($request->date) {
            try {
                $date = Carbon::parse($request->date)->startOfDay();
            } catch (\Exception $e) {
                $date = today(); // format tanggal salah
            }
        }
        if ($date->lt(today()) || $date->gt(today()->addDays(13))) {
            $date = today();
        }

        $tables = $venue->tables()->where('is_active', true)->orderBy('name')->get();
        $bookings = Booking::active()
            ->whereIn('mahjong_table_id', $tables->pluck('id'))
            ->whereDate('date', $date)
            ->get();

        // Status tiap slot 1 jam per meja: free | booked | past
        // $slots = [table_id => ['10:00' => 'free', '11:00' => 'booked', ...]]
        $slots = [];
        foreach ($tables as $table) {
            for ($h = (int) $venue->openHour(); $h < (int) $venue->closeHour(); $h++) {
                $time = ($h < 10 ? '0'.$h : $h).':00'; // 9 -> "09:00"
                $status = 'free';
                foreach ($bookings as $booking) {
                    if ($booking->mahjong_table_id == $table->id && $booking->startHour() <= $time && $booking->endHour() > $time) {
                        $status = 'booked';
                    }
                }
                if ($status == 'free' && Carbon::parse($date->toDateString().' '.$time)->lte(now())) {
                    $status = 'past'; // jam yang sudah lewat
                }

                $slots[$table->id][$time] = $status;
            }
        }

        $venue->load('amenities');
        $avgRating = $venue->reviews()->avg('rating');
        // Ulasan: 5 per halaman, terbaru dulu (?reviews=2 untuk halaman berikutnya)
        $reviews = $venue->reviews()->with('user')->latest()->paginate(5, ['*'], 'reviews')->withQueryString();

        // Jumlah ulasan untuk tiap bintang (5 sampai 1), untuk grafik ringkasan
        $ratingCounts = [];
        for ($star = 5; $star >= 1; $star--) {
            $ratingCounts[$star] = $venue->reviews()->where('rating', $star)->count();
        }

        return view('venues.show', compact('venue', 'tables', 'date', 'slots', 'bookings', 'reviews', 'ratingCounts', 'avgRating'));
    }

    private function cities()
    {
        return Venue::approved()->distinct()->orderBy('city')->pluck('city');
    }
}
