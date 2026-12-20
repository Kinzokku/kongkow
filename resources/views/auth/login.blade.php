@extends('layouts.app')
@section('title', __('Login'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card p-4">
            <img src="{{ asset('images/logo.png') }}" alt="Kongkow" height="64" class="d-block mx-auto mb-3">
            <h1 class="h4 mb-3">{{ __('Login') }}</h1>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autofocus>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('Password') }}</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">{{ __('Remember me') }}</label>
                </div>
                <button class="btn btn-primary w-100">{{ __('Login') }}</button>
            </form>

            <p class="text-center mt-3 mb-0 small">
                {{ __("Don't have an account?") }} <a href="{{ route('register') }}">{{ __('Register') }}</a>
            </p>
        </div>
    </div>
</div>
@endsection
