@extends('layouts.app')
@section('title', __('Admin Dashboard'))

@section('content')
<h1 class="h3 mb-4">{{ __('Admin Dashboard') }}</h1>

<div class="row g-3 mb-4">
    @include('partials.stat-card', ['icon' => 'people', 'label' => __('Users'), 'value' => $userCount])
    @include('partials.stat-card', ['icon' => 'shop', 'label' => __('Active venues'), 'value' => $venueCount])
    @include('partials.stat-card', ['icon' => 'calendar-check', 'label' => __('Bookings'), 'value' => $bookingCount])
    @include('partials.stat-card', ['icon' => 'hourglass-split', 'label' => __('Venues awaiting approval'), 'value' => $pendingVenues->count()])
</div>

<div class="card p-3">
    <h2 class="h5">{{ __('Venues awaiting approval') }}</h2>
    @forelse ($pendingVenues as $venue)
        <div class="d-flex flex-wrap justify-content-between align-items-center border-top py-2 gap-2">
            <div>
                <strong>{{ $venue->name }}</strong> · {{ $venue->city }}
                <div class="small text-muted">{{ __('Host') }}: {{ $venue->host->name }}</div>
            </div>
            @include('admin.venues.actions')
        </div>
    @empty
        <p class="text-muted mb-0">{{ __('No venues awaiting approval.') }}</p>
    @endforelse
</div>
@endsection
