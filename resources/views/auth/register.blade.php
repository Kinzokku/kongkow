@extends('layouts.app')
@section('title', __('Register'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card p-4">
            <img src="{{ asset('images/logo.png') }}" alt="Kongkow" height="64" class="d-block mx-auto mb-3">
            <h1 class="h4 mb-3">{{ __('Create an account') }}</h1>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Pilih role: pemain atau venue host --}}
                <label class="form-label">{{ __('Register as') }}</label>
                {{-- ?role=host dari tombol "Daftarkan venue" langsung memilih Venue Host --}}
                @php $role = old('role', request('role', 'player')); @endphp
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="role" id="role-player" value="player" @checked($role == 'player')>
                        <label class="btn btn-outline-primary w-100 h-100 text-start p-3" for="role-player">
                            <i class="bi bi-person fs-4"></i>
                            <div class="fw-semibold">{{ __('Player') }}</div>
                            <small>{{ __('Find and book mahjong tables') }}</small>
                        </label>
                    </div>
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="role" id="role-host" value="host" @checked($role == 'host')>
                        <label class="btn btn-outline-primary w-100 h-100 text-start p-3" for="role-host">
                            <i class="bi bi-shop fs-4"></i>
                            <div class="fw-semibold">{{ __('Venue Host') }}</div>
                            <small>{{ __('List your mahjong venue') }}</small>
                        </label>
                    </div>
                </div>
                @error('role') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                <div class="mb-3">
                    <label class="form-label">{{ __('Full name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('Phone number') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Password') }}</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Confirm password') }}</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <button class="btn btn-primary w-100">{{ __('Register') }}</button>
            </form>

            <p class="text-center mt-3 mb-0 small">
                {{ __('Already have an account?') }} <a href="{{ route('login') }}">{{ __('Login') }}</a>
            </p>
        </div>
    </div>
</div>
@endsection
