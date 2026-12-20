<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    // Ulasan hanya untuk booking milik sendiri yang sudah selesai, satu kali
    public function store(Request $request, Booking $booking)
    {
        Gate::authorize('view', $booking);

        if ($booking->status !== 'completed') {
            return back()->with('error', __('You can only review a completed booking.'));
        }
        if ($booking->review()->exists()) {
            return back()->with('error', __('You have already reviewed this booking.'));
        }

        $data = $this->validateReview($request);
        $data['user_id'] = auth()->id();
        $data['venue_id'] = $booking->table->venue_id;
        $booking->review()->create($data);

        return back()->with('success', __('Thank you for your review!'));
    }

    public function update(Request $request, Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);
        $review->update($this->validateReview($request));

        return back()->with('success', __('Review updated.'));
    }

    public function destroy(Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);
        $review->delete();

        return back()->with('success', __('Review deleted.'));
    }

    private function validateReview(Request $request): array
    {
        return $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);
    }
}
