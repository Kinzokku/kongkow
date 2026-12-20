@extends('layouts.app')
@section('title', __('My Bookings'))

@section('content')
<h1 class="h3 mb-3">{{ __('My Bookings') }}</h1>

<ul class="nav nav-pills flex-nowrap overflow-x-auto gap-1 mb-3">
    @foreach (['all' => __('All'), 'unpaid' => __('Unpaid'), 'paid' => __('Paid'), 'completed' => __('Completed'), 'cancelled' => __('Cancelled')] as $key => $label)
        <li class="nav-item">
            <a class="nav-link text-nowrap fw-semibold {{ $tab === $key ? 'active' : 'text-body' }}" href="{{ route('bookings.index', $key === 'all' ? [] : ['tab' => $key]) }}">
                {{ $label }} <span class="badge rounded-pill {{ $tab === $key ? 'text-bg-light' : 'text-bg-secondary bg-opacity-25 text-body' }}">{{ $tabCounts[$key] }}</span>
            </a>
        </li>
    @endforeach
</ul>

@if ($tab === 'unpaid' && $bookings->isNotEmpty())
    <div class="alert alert-warning small py-2"><i class="bi bi-exclamation-circle"></i> {{ __('Unpaid bookings still hold the slot. Pay now or cancel to free it for others.') }}</div>
@endif

<div class="card">
    @forelse ($bookings as $booking)
        <a href="{{ route('bookings.show', $booking) }}" class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 text-decoration-none text-body {{ ! $loop->last ? 'border-bottom' : '' }}">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-light border rounded text-center px-2 py-1" style="min-width: 52px">
                    <div class="small text-muted lh-1">{{ $booking->date->translatedFormat('M') }}</div>
                    <div class="fw-bold fs-5 lh-sm">{{ $booking->date->format('d') }}</div>
                </div>
                <div>
                    <div class="fw-semibold">{{ $booking->table->venue->name }}</div>
                    <div class="small text-muted">{{ $booking->date->translatedFormat('l') }}, {{ $booking->startHour() }}–{{ $booking->endHour() }}, {{ $booking->table->name }}</div>
                    <div class="small text-muted">{{ $booking->code }}</div>
                </div>
            </div>
            <div class="text-end">
                @include('partials.status-badge', ['status' => $booking->status])
                <div class="fw-bold mt-1">{{ rupiah($booking->total_price) }}</div>
            </div>
        </a>
    @empty
        <div class="p-5 text-center text-muted">
            {{ $tab === 'all' ? __("You haven't booked anything yet.") : __('No bookings in this category.') }}
            @if ($tab === 'all') <div><a href="{{ route('venues.index') }}" class="btn btn-primary mt-3">{{ __('Find a venue') }}</a></div> @endif
        </div>
    @endforelse
</div>

<div class="mt-3">{{ $bookings->links() }}</div>
@endsection
