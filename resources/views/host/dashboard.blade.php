@extends('layouts.app')
@section('title', __('Host Dashboard'))

@section('content')
<h1 class="h3 mb-4">{{ __('Host Dashboard') }}</h1>

<div class="row g-3 mb-4">
    @include('partials.stat-card', ['icon' => 'shop', 'label' => __('My venues'), 'value' => $venueCount])
    @include('partials.stat-card', ['icon' => 'calendar-day', 'label' => __('Bookings today'), 'value' => $todayCount])
    @include('partials.stat-card', ['icon' => 'person-check', 'label' => __('Need action'), 'value' => $actionCount])
    @include('partials.stat-card', ['icon' => 'cash-coin', 'label' => __('Revenue this month'), 'value' => rupiah($revenue)])
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 mb-0">{{ __('Upcoming paid bookings') }}</h2>
    <a href="{{ route('host.bookings.index') }}">{{ __('See all') }} <i class="bi bi-arrow-right"></i></a>
</div>
@include('partials.booking-table', ['showUser' => true, 'actions' => 'host.bookings.actions'])

@if ($venueCount === 0)
    <div class="alert alert-info mt-3">
        {{ __("You don't have any venues yet.") }} <a href="{{ route('host.venues.create') }}">{{ __('Add venue') }}</a>
    </div>
@endif
@endsection
