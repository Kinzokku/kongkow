<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class VenueController extends Controller
{
    public function index()
    {
        $venues = auth()->user()->venues()->withCount('tables')->latest()->get();

        return view('host.venues.index', compact('venues'));
    }

    public function create()
    {
        return view('host.venues.form', ['venue' => new Venue(), 'amenities' => Amenity::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateVenue($request);
        $data['status'] = 'pending'; // harus disetujui admin dulu

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('venues', 'public');
        }

        $venue = auth()->user()->venues()->create($data);
        $venue->amenities()->sync($request->input('amenities', []));

        return redirect()->route('host.venues.index')->with('success', __('Venue created. Waiting for admin approval.'));
    }

    public function edit(Venue $venue)
    {
        Gate::authorize('manage', $venue);

        return view('host.venues.form', ['venue' => $venue, 'amenities' => Amenity::orderBy('name')->get()]);
    }

    public function update(Request $request, Venue $venue)
    {
        Gate::authorize('manage', $venue);
        $data = $this->validateVenue($request);

        if ($request->hasFile('photo')) {
            if ($venue->photo) {
                Storage::disk('public')->delete($venue->photo); // hapus foto lama
            }
            $data['photo'] = $request->file('photo')->store('venues', 'public');
        }

        $venue->update($data);
        $venue->amenities()->sync($request->input('amenities', []));

        return redirect()->route('host.venues.index')->with('success', __('Venue updated.'));
    }

    public function destroy(Venue $venue)
    {
        Gate::authorize('manage', $venue);

        if ($venue->photo) {
            Storage::disk('public')->delete($venue->photo);
        }
        $venue->delete();

        return redirect()->route('host.venues.index')->with('success', __('Venue deleted.'));
    }

    private function validateVenue(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'city' => 'required|string|max:50',
            'address' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'open_time' => 'required|date_format:H:i',
            'close_time' => 'required|date_format:H:i|after:open_time',
            'photo' => 'nullable|image|max:2048', // maks 2 MB
            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',
        ]);
        unset($data['amenities']); // amenities disimpan lewat sync(), bukan kolom

        return $data;
    }
}
