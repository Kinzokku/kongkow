@extends('layouts.app')
@section('title', __('My Venues'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ __('My Venues') }}</h1>
    <a href="{{ route('host.venues.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> {{ __('Add venue') }}</a>
</div>

<div class="row g-3">
    @forelse ($venues as $venue)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100">
                <img src="{{ $venue->photoUrl() }}" class="card-img-top venue-thumb" alt="{{ $venue->name }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <h2 class="h6 mb-1">{{ $venue->name }}</h2>
                        @include('partials.status-badge', ['status' => $venue->status])
                    </div>
                    <p class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> {{ $venue->city }} · {{ $venue->openHour() }}–{{ $venue->closeHour() }}</p>
                    <p class="small mb-0">{{ $venue->tables_count }} {{ __('tables') }}</p>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <a href="{{ route('host.venues.tables.index', $venue) }}" class="btn btn-sm btn-primary flex-grow-1"><i class="bi bi-grid-3x3-gap"></i> {{ __('Manage tables') }}</a>
                    @include('partials.row-actions', ['edit' => route('host.venues.edit', $venue), 'delete' => route('host.venues.destroy', $venue)])
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card p-5 text-center text-muted">{{ __("You don't have any venues yet.") }}</div></div>
    @endforelse
</div>
@endsection
