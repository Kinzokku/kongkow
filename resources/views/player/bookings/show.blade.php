@extends('layouts.app')
@section('title', $booking->code)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <a href="{{ route('bookings.index') }}" class="small"><i class="bi bi-arrow-left"></i> {{ __('My Bookings') }}</a>
        <div class="card p-4 mt-2">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h5 mb-0">{{ __('Booking details') }}</h1>
                @include('partials.status-badge', ['status' => $booking->status])
            </div>

            @include('player.bookings.summary')

            @if ($booking->payment)
                <hr>
                <p class="small mb-0 text-muted">
                    <i class="bi bi-receipt"></i> {{ __('Paid via') }} <strong>{{ strtoupper(str_replace('_', ' ', $booking->payment->method)) }}</strong>
                    · {{ $booking->payment->reference }} · {{ $booking->payment->paid_at->translatedFormat('d M Y H:i') }}
                </p>
            @endif

            @if ($booking->status === 'pending_payment')
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('payments.create', $booking) }}" class="btn btn-primary flex-grow-1">{{ __('Pay now') }}</a>
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('{{ __('Cancel this booking?') }}')">
                        @csrf @method('PATCH')
                        <button class="btn btn-outline-danger">{{ __('Cancel booking') }}</button>
                    </form>
                </div>
            @elseif ($booking->status === 'paid')
                <div class="alert alert-info small mt-3 mb-0"><i class="bi bi-info-circle"></i> {{ __('Show this booking code to the venue staff when you arrive.') }}</div>
            @endif

            @if ($booking->status === 'completed')
                @include('player.bookings.review')
            @endif

            {{-- Main Bareng --}}
            @if (in_array($booking->status, ['pending_payment', 'paid']))
                <hr>
                <form method="POST" action="{{ route('bookings.open-play', $booking) }}">
                    @csrf @method('PATCH')
                    <div class="form-check form-switch mb-2">
                        <input type="checkbox" name="is_open_play" value="1" class="form-check-input" id="op-switch" @checked($booking->is_open_play)>
                        <label class="form-check-label fw-semibold" for="op-switch">{{ __('Open for Play Together') }}</label>
                    </div>
                    <input type="text" name="open_play_title" value="{{ $booking->open_play_title }}" maxlength="100" class="form-control form-control-sm mb-2" placeholder="{{ __('Title, e.g. FUN MABAR INTERMEDIATE') }}">
                    <textarea name="open_play_description" rows="5" maxlength="3000" class="form-control form-control-sm mb-2" placeholder="{{ __('Description: level, house rules, how to pay, anything players should know') }}">{{ $booking->open_play_description }}</textarea>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary">{{ __('Save') }}</button>
                        @if ($booking->is_open_play)
                            <a href="{{ route('open-plays.show', $booking) }}" class="btn btn-sm btn-link">{{ __('Manage join requests') }} ({{ $booking->participants->where('pivot.status', '!=', 'rejected')->count() }})</a>
                        @endif
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
