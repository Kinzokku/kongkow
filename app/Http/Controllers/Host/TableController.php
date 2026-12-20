<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\MahjongTable;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TableController extends Controller
{
    // Semua aksi dicek lewat venue induknya: host harus pemilik venue.
    // Untuk edit/update/hapus, meja juga harus milik venue itu (kalau tidak -> 404).
    public function index(Venue $venue)
    {
        Gate::authorize('manage', $venue);
        $tables = $venue->tables()->orderBy('name')->get();

        return view('host.tables.index', compact('venue', 'tables'));
    }

    public function create(Venue $venue)
    {
        Gate::authorize('manage', $venue);

        return view('host.tables.form', ['venue' => $venue, 'table' => new MahjongTable(['is_active' => true])]);
    }

    public function store(Request $request, Venue $venue)
    {
        Gate::authorize('manage', $venue);
        $venue->tables()->create($this->validateTable($request));

        return redirect()->route('host.venues.tables.index', $venue)->with('success', __('Table added.'));
    }

    public function edit(Venue $venue, MahjongTable $table)
    {
        Gate::authorize('manage', $venue);
        abort_if($table->venue_id != $venue->id, 404);

        return view('host.tables.form', compact('venue', 'table'));
    }

    public function update(Request $request, Venue $venue, MahjongTable $table)
    {
        Gate::authorize('manage', $venue);
        abort_if($table->venue_id != $venue->id, 404);
        $table->update($this->validateTable($request));

        return redirect()->route('host.venues.tables.index', $venue)->with('success', __('Table updated.'));
    }

    public function destroy(Venue $venue, MahjongTable $table)
    {
        Gate::authorize('manage', $venue);
        abort_if($table->venue_id != $venue->id, 404);
        $table->delete();

        return redirect()->route('host.venues.tables.index', $venue)->with('success', __('Table deleted.'));
    }

    private function validateTable(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'type' => 'required|in:regular,vip',
            'price_per_hour' => 'required|integer|min:1000|max:10000000',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
