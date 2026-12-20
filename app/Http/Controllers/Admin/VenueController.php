<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function index(Request $request)
    {
        $query = Venue::with('host')->withCount('tables');
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $venues = $query->latest()->paginate(10)->withQueryString();

        return view('admin.venues.index', compact('venues'));
    }

    // Setujui / tolak venue
    public function updateStatus(Request $request, Venue $venue)
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);
        $venue->update($data);

        return back()->with('success', __('Venue status updated.'));
    }
}
