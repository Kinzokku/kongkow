<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

// Main Bareng. "Pembuat meja" = pemain yang booking mejanya lalu membuka untuk umum
// (beda dengan role host = pemilik venue). Alur gabung:
// 1. Pemain minta gabung                  -> requested
// 2. Pembuat meja memasukkan ke waitlist  -> waitlisted
// 3. Pemain upload bukti transfer         -> payment_submitted
// 4. Pembuat meja menerima                -> joined (atau menolak -> rejected)
class OpenPlayController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->openQuery()->with(['user', 'table.venue', 'participants']);

        // Filter lokasi (kota venue)
        if ($request->city) {
            $query->whereHas('table.venue', function ($venue) use ($request) {
                $venue->where('city', $request->city);
            });
        }

        // Filter waktu: pagi (< 12:00), siang (12:00-17:00), malam (>= 17:00)
        if ($request->time == 'morning') {
            $query->where('start_time', '<', '12:00');
        } elseif ($request->time == 'afternoon') {
            $query->where('start_time', '>=', '12:00')->where('start_time', '<', '17:00');
        } elseif ($request->time == 'evening') {
            $query->where('start_time', '>=', '17:00');
        }

        // Urutan: paling dekat waktunya (default) atau paling murah
        if ($request->sort == 'cheapest') {
            $query->orderBy('total_price');
        }
        $bookings = $query->orderBy('date')->orderBy('start_time')->get();

        $cities = Venue::approved()->distinct()->orderBy('city')->pluck('city');

        return view('player.open-plays.index', compact('bookings', 'cities'));
    }

    public function show(Booking $booking)
    {
        abort_unless($booking->is_open_play, 404);
        $booking->load('user', 'table.venue', 'participants');

        $myRequest = $booking->participants->where('id', auth()->id())->first();
        $isOwner = $booking->user_id === auth()->id();

        return view('player.open-plays.show', compact('booking', 'myRequest', 'isOwner'));
    }

    // 1. Minta gabung
    public function requestJoin(Booking $booking)
    {
        if (! $this->isOpen($booking)) {
            return back()->with('error', __('This table is not open for joining.'));
        }
        if ($booking->user_id == auth()->id()) {
            return back()->with('error', __('This is your own booking.'));
        }
        if ($booking->participants()->where('user_id', auth()->id())->exists()) {
            return back()->with('error', __('You have already sent a request for this table.'));
        }
        if ($booking->seatsTaken() >= 4) {
            return back()->with('error', __('This table is already full.'));
        }

        $booking->participants()->attach(auth()->id(), ['status' => 'requested']);

        return back()->with('success', __('Request sent! Wait for the host to respond.'));
    }

    // 3. Upload bukti bayar (setelah dimasukkan ke waitlist)
    public function submitProof(Request $request, Booking $booking)
    {
        $participant = $booking->participants()->where('user_id', auth()->id())->first();

        if (! $participant || ! in_array($participant->pivot->status, ['waitlisted', 'payment_submitted'])) {
            return back()->with('error', __('You can upload payment proof after the host puts you on the waitlist.'));
        }

        $data = $request->validate([
            'proof' => 'required|image|max:2048',
            'note' => 'nullable|string|max:255',
        ]);

        $booking->participants()->updateExistingPivot(auth()->id(), [
            'status' => 'payment_submitted',
            'proof' => $request->file('proof')->store('proofs', 'public'),
            'note' => $data['note'] ?? null,
        ]);

        return back()->with('success', __('Payment proof sent. The host will check it soon.'));
    }

    // 2 & 4. Pembuat meja memproses permintaan: waitlist / admit / reject
    public function decide(Request $request, Booking $booking, User $user)
    {
        Gate::authorize('view', $booking); // hanya pembuat meja (pemilik booking)

        $request->validate(['action' => 'required|in:waitlist,admit,reject']);
        $action = $request->action;

        $participant = $booking->participants()->where('user_id', $user->id)->firstOrFail();
        $current = $participant->pivot->status;

        // Tentukan status baru, dan pastikan status sekarang cocok dengan aksinya
        $newStatus = null;
        if ($action == 'waitlist' && $current == 'requested') {
            $newStatus = 'waitlisted';
        } elseif ($action == 'admit' && $current == 'payment_submitted') {
            $newStatus = 'joined';
        } elseif ($action == 'reject' && $current != 'joined' && $current != 'rejected') {
            $newStatus = 'rejected';
        }

        if ($newStatus == null) {
            return back()->with('error', __('This request cannot be processed that way.'));
        }
        if ($newStatus == 'joined' && $booking->seatsTaken() >= 4) {
            return back()->with('error', __('This table is already full.'));
        }

        $booking->participants()->updateExistingPivot($user->id, ['status' => $newStatus]);

        return back()->with('success', __('Request updated.'));
    }

    // Pemain membatalkan permintaan / keluar
    public function cancel(Booking $booking)
    {
        $booking->participants()->detach(auth()->id());

        return back()->with('success', __('You left the table.'));
    }

    // Pemilik booking mengatur Main Bareng: buka/tutup, judul, deskripsi
    public function update(Request $request, Booking $booking)
    {
        Gate::authorize('view', $booking);

        $data = $request->validate([
            'open_play_title' => 'nullable|string|max:100',
            'open_play_description' => 'nullable|string|max:3000',
        ]);
        $data['is_open_play'] = $request->boolean('is_open_play');
        $booking->update($data);

        return back()->with('success', __('Play Together setting updated.'));
    }

    private function openQuery()
    {
        return Booking::where('is_open_play', true)
            ->whereIn('status', ['pending_payment', 'paid'])
            ->whereDate('date', '>=', today());
    }

    private function isOpen(Booking $booking): bool
    {
        return $booking->is_open_play
            && in_array($booking->status, ['pending_payment', 'paid'])
            && $booking->date->gte(today());
    }
}
