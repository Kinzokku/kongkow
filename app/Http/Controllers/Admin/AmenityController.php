<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AmenityController extends Controller
{
    public function index()
    {
        $amenities = Amenity::withCount('venues')->orderBy('name')->paginate(10);

        return view('admin.amenities.index', compact('amenities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:50|unique:amenities,name']);
        Amenity::create($data);

        return redirect()->route('admin.amenities.index')->with('success', __('Amenity added.'));
    }

    public function edit(Amenity $amenity)
    {
        return view('admin.amenities.edit', compact('amenity'));
    }

    public function update(Request $request, Amenity $amenity)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('amenities')->ignore($amenity)],
        ]);
        $amenity->update($data);

        return redirect()->route('admin.amenities.index')->with('success', __('Amenity updated.'));
    }

    public function destroy(Amenity $amenity)
    {
        $amenity->delete();

        return redirect()->route('admin.amenities.index')->with('success', __('Amenity deleted.'));
    }
}
