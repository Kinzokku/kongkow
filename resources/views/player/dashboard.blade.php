@extends('layouts.app')
@section('title', __('Home'))

@section('content')
<div class="d-flex justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">{{ __('Hello') }}, {{ explode(' ', auth()->user()->name)[0] }}</h1>
    <a href="{{ route('venues.index') }}" class="btn btn-primary"><i class="bi bi-search me-1"></i> {{ __('Find a venue') }}</a>
</div>

{{-- 1. Pengingat booking belum dibayar (hanya muncul kalau ada) --}}
@if ($unpaid->isNotEmpty())
    <div class="alert alert-warning mb-4">
        <h2 class="h6 mb-2"><i class="bi bi-exclamation-circle me-1"></i> {{ __('Needs your action') }}</h2>
        @foreach ($unpaid as $booking)
            <div class="d-flex justify-content-between align-items-center gap-2 py-1">
                <span><strong>{{ $booking->table->venue->name }}, {{ $booking->date->translatedFormat('d M') }}</strong> · {{ __('booking not paid yet') }}</span>
                <a href="{{ route('payments.create', $booking) }}" class="btn btn-sm btn-warning fw-semibold">{{ __('Pay now') }}</a>
            </div>
        @endforeach
    </div>
@endif

<div class="row g-4 mb-5">
    {{-- 2. Main berikutnya, dengan foto venue --}}
    <div class="col-lg-8">
        @if ($next)
            <div class="card overflow-hidden h-100">
                <div class="row g-0 h-100">
                    <div class="col-md-5">
                        <img src="{{ $next->table->venue->photoUrl() }}" alt="{{ $next->table->venue->name }}" class="w-100 h-100" style="object-fit: cover; min-height: 200px">
                    </div>
                    <div class="col-md-7 p-4 d-flex flex-column justify-content-center">
                        <div class="small text-muted mb-1">{{ __('Your next game') }}</div>
                        <h2 class="h4 mb-2">
                            @if ($next->is_open_play)
                                @include('player.open-plays.title', ['booking' => $next])
                            @else
                                {{ $next->table->venue->name }}
                            @endif
                        </h2>
                        <p class="mb-3">
                            {{ $next->date->translatedFormat('l, d M') }} · {{ $next->startHour() }}–{{ $next->endHour() }}<br>
                            <span class="text-muted">{{ $next->table->venue->name }}, {{ $next->table->name }}</span>
                        </p>
                        <div>
                            <a href="{{ route('bookings.show', $next) }}" class="btn btn-outline-primary btn-sm">{{ __('View details') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card p-4 h-100 d-flex flex-column justify-content-center text-center">
                <h2 class="h5">{{ __('No games planned yet') }}</h2>
                <p class="text-muted">{{ __('Pick a venue, choose a free hour and gather your friends.') }}</p>
                <div><a href="{{ route('venues.index') }}" class="btn btn-primary">{{ __('Book a table') }}</a></div>
            </div>
        @endif
    </div>

    {{-- 3. Main Bareng yang aku ikuti --}}
    <div class="col-lg-4">
        <h2 class="h6 mb-2">{{ __('Your Play Together') }}</h2>
        <div class="list-group">
            @forelse ($myRequests as $booking)
                <a href="{{ route('open-plays.show', $booking) }}" class="list-group-item list-group-item-action py-3">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <span class="fw-semibold">@include('player.open-plays.title')</span>
                        @include('partials.status-badge', ['status' => $booking->pivot->status])
                    </div>
                    <div class="small text-muted">{{ $booking->date->translatedFormat('D, d M') }} · {{ $booking->startHour() }} · {{ $booking->table->venue->name }}</div>
                </a>
            @empty
                <div class="list-group-item py-3 small text-muted">
                    {{ __('You have not joined any game yet.') }}
                    <a href="{{ route('open-plays.index') }}">{{ __('Find one') }}</a>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- 4. Meja yang cari pemain --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h6 mb-0">{{ __('Find friends to play') }}</h2>
    <a href="{{ route('open-plays.index') }}" class="small fw-semibold">{{ __('See all') }}</a>
</div>
<div class="list-group">
    @forelse ($openPlays as $booking)
        <a href="{{ route('open-plays.show', $booking) }}" class="list-group-item list-group-item-action d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <div>
                <div class="fw-semibold">@include('player.open-plays.title')</div>
                <div class="small text-muted">{{ $booking->date->translatedFormat('D, d M') }} · {{ $booking->startHour() }} · {{ $booking->table->venue->name }}</div>
            </div>
            <div class="text-end small">
                <div><i class="bi bi-people"></i> {{ $booking->seatsTaken() }}/4</div>
                <div class="fw-bold text-primary">{{ rupiah($booking->pricePerPerson()) }}/{{ __('person') }}</div>
            </div>
        </a>
    @empty
        <div class="list-group-item py-3 small text-muted">{{ __('No open tables right now.') }}</div>
    @endforelse
</div>
@endsection
