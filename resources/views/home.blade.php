@extends('layouts.app')
@section('main-class', '')

@section('content')
{{-- Hero: foto ubin mahjong dengan lapisan hijau transparan di atasnya --}}
<section class="text-white py-5" style="background: linear-gradient(rgba(14, 90, 71, .88), rgba(14, 90, 71, .88)), url('{{ asset('images/hero.jpg') }}') center / cover">
    <div class="container py-lg-5">
        <div class="col-lg-7">
            <h1 class="display-5 fw-bold mb-3">{{ __('Mahjong Community App') }}</h1>
            <p class="lead mb-4">{{ __('The all-in-one platform to rent a mahjong table and find friends to play together. Playing mahjong is now easier and more fun!') }}</p>
            @include('venues.search')
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">{{ __('Latest venues') }}</h2>
        <a href="{{ route('venues.index') }}" class="fw-semibold">{{ __('See all') }}</a>
    </div>
    <div class="row g-3">
        @forelse ($venues as $venue)
            @include('venues.card')
        @empty
            <p class="text-muted">{{ __('No venues yet.') }}</p>
        @endforelse
    </div>

    <h2 class="h4 mt-5 mb-3">{{ __('How it works') }}</h2>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100 p-4">
                <i class="bi bi-search fs-2 text-primary mb-2"></i>
                <h3 class="h6">1. {{ __('Find a venue') }}</h3>
                <p class="small text-muted mb-0">{{ __('Search by city or name.') }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4">
                <i class="bi bi-calendar-check fs-2 text-primary mb-2"></i>
                <h3 class="h6">2. {{ __('Pick a table & time') }}</h3>
                <p class="small text-muted mb-0">{{ __('See which hours are still free.') }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4">
                <i class="bi bi-wallet2 fs-2 text-primary mb-2"></i>
                <h3 class="h6">3. {{ __('Pay & play') }}</h3>
                <p class="small text-muted mb-0">{{ __('Pay instantly, then show your booking code.') }}</p>
            </div>
        </div>
    </div>

    {{-- Ajakan untuk pemilik venue --}}
    <div class="card bg-primary text-white border-0 p-4 p-lg-5 mt-5">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h2 class="h4 fw-bold">{{ __('Own a mahjong venue?') }}</h2>
                <p class="mb-0 opacity-75">{{ __('List it on Kongkow for free. Manage tables, schedules and incoming bookings in one place.') }}</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('register', ['role' => 'host']) }}" class="btn btn-warning btn-lg fw-semibold">{{ __('List your venue') }}</a>
            </div>
        </div>
    </div>
</section>
@endsection
