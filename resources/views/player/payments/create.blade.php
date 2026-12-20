@extends('layouts.app')
@section('title', __('Payment'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h4 mb-3">{{ __('Payment') }}</h1>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card p-3 h-100">
                    <h2 class="h6">{{ __('Booking summary') }}</h2>
                    @include('player.bookings.summary')
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 h-100">
                    <h2 class="h6">{{ __('Choose payment method') }}</h2>
                    <form method="POST" action="{{ route('payments.store', $booking) }}">
                        @csrf
                        <input type="radio" class="btn-check" name="method" id="method-qris" value="qris" @checked(old('method', 'qris') == 'qris')>
                        <label class="btn btn-outline-primary w-100 text-start mb-2" for="method-qris"><i class="bi bi-qr-code"></i> QRIS</label>

                        <input type="radio" class="btn-check" name="method" id="method-va" value="virtual_account" @checked(old('method') == 'virtual_account')>
                        <label class="btn btn-outline-primary w-100 text-start mb-2" for="method-va"><i class="bi bi-bank"></i> Virtual Account</label>

                        <input type="radio" class="btn-check" name="method" id="method-ewallet" value="ewallet" @checked(old('method') == 'ewallet')>
                        <label class="btn btn-outline-primary w-100 text-start mb-2" for="method-ewallet"><i class="bi bi-wallet2"></i> E-Wallet</label>
                        @error('method') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                        <button class="btn btn-primary w-100">{{ __('Pay') }} {{ rupiah($booking->total_price) }}</button>
                    </form>
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="mt-2" onsubmit="return confirm('{{ __('Cancel this booking?') }}')">
                        @csrf @method('PATCH')
                        <button class="btn btn-link text-danger w-100 btn-sm">{{ __('Cancel booking') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
