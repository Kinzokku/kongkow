@extends('layouts.app')
@section('title', __('Play Together'))

@section('content')
{{-- Banner --}}
<div class="card bg-primary text-white border-0 p-4 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-md-8">
            <h1 class="h3 fw-bold mb-1">{{ __('Play Together') }}</h1>
            <p class="mb-0">{{ __('Short of players? Join a table someone has opened, or open your own table and find friends to play with.') }}</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('venues.index') }}" class="btn btn-warning fw-semibold"><i class="bi bi-plus-lg"></i> {{ __('Open my own table') }}</a>
        </div>
    </div>
</div>

{{-- Filter --}}
<form class="row g-2 align-items-end mb-3">
    <div class="col-6 col-md-3">
        <label class="form-label small fw-semibold mb-1" for="city">{{ __('Location') }}</label>
        <select name="city" id="city" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">{{ __('All cities') }}</option>
            @foreach ($cities as $city)
                <option value="{{ $city }}" @selected(request('city') == $city)>{{ $city }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label small fw-semibold mb-1" for="time">{{ __('Time') }}</label>
        <select name="time" id="time" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">{{ __('Any time') }}</option>
            <option value="morning" @selected(request('time') == 'morning')>{{ __('Morning') }}</option>
            <option value="afternoon" @selected(request('time') == 'afternoon')>{{ __('Afternoon') }}</option>
            <option value="evening" @selected(request('time') == 'evening')>{{ __('Evening') }}</option>
        </select>
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label small fw-semibold mb-1" for="sort">{{ __('Sort by') }}</label>
        <select name="sort" id="sort" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="soonest">{{ __('Soonest') }}</option>
            <option value="cheapest" @selected(request('sort') == 'cheapest')>{{ __('Cheapest per person') }}</option>
        </select>
    </div>
    <div class="col-6 col-md-3 text-md-end small text-muted">
        {{ $bookings->count() }} {{ __('open tables') }}
    </div>
</form>

{{-- Daftar meja --}}
<div class="card">
    @forelse ($bookings as $booking)
        @php $seats = $booking->seatsTaken(); @endphp
        <a href="{{ route('open-plays.show', $booking) }}" class="d-flex flex-wrap align-items-center gap-3 p-3 text-decoration-none text-body {{ ! $loop->last ? 'border-bottom' : '' }}">
            {{-- Tanggal --}}
            <div class="bg-light border rounded text-center px-2 py-1" style="min-width: 60px">
                <div class="small text-muted">{{ $booking->date->translatedFormat('D') }}</div>
                <div class="fw-bold fs-5 lh-1">{{ $booking->date->format('d') }}</div>
                <div class="small text-muted">{{ $booking->date->translatedFormat('M') }}</div>
            </div>

            {{-- Info --}}
            <div class="flex-grow-1" style="min-width: 200px">
                <div class="fw-bold">@include('player.open-plays.title')</div>
                <div class="small text-muted">
                    <i class="bi bi-clock"></i> {{ $booking->startHour() }}–{{ $booking->endHour() }}
                    <span class="ms-2"><i class="bi bi-geo-alt"></i> {{ $booking->table->venue->name }}</span>
                </div>
                <div class="small text-muted">{{ __('Hosted by') }} {{ $booking->user->name }}</div>
            </div>

            {{-- Pemain --}}
            <div class="text-center">
                @include('player.open-plays.seats')
                <div class="small {{ $seats >= 4 ? 'text-danger' : 'text-muted' }} mt-1">
                    {{ $seats >= 4 ? __('Full') : (4 - $seats).' '.__('seats left') }}
                </div>
            </div>

            {{-- Harga --}}
            <div class="text-end" style="min-width: 110px">
                <div class="fw-bold text-primary">{{ rupiah($booking->pricePerPerson()) }}</div>
                <div class="small text-muted">{{ __('per person') }}</div>
            </div>
        </a>
    @empty
        <div class="p-5 text-center text-muted">
            {{ __('No open tables right now.') }}
            <div class="small mt-1">{{ __('Open your own: tick "Open for Play Together" when booking a table.') }}</div>
        </div>
    @endforelse
</div>
@endsection
