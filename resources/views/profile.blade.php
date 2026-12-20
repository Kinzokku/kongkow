@extends('layouts.app')
@section('title', __('Profile'))

@section('content')
<div class="card p-4 mx-auto" style="max-width: 600px">
    <h1 class="h4 mb-4">{{ __('Profile') }}</h1>
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="d-flex align-items-center gap-3 mb-4">
            @include('partials.avatar', ['user' => $user, 'size' => 96])
            <div class="flex-grow-1">
                <label class="form-label fw-semibold mb-1" for="avatar">{{ __('Profile photo') }}</label>
                <input type="file" name="avatar" id="avatar" accept="image/*" class="form-control form-control-sm @error('avatar') is-invalid @enderror">
                @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">{{ __('JPG or PNG, max 2 MB.') }}</div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('Email') }}</label>
            <input type="email" value="{{ $user->email }}" class="form-control" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label" for="name">{{ __('Full name') }}</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="phone">{{ __('Phone number') }}</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror">
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">{{ __('Your phone number is used for the WhatsApp button in Play Together.') }}</div>
        </div>

        <h2 class="h6 mt-4">{{ __('Change password') }}</h2>
        <p class="small text-muted">{{ __('Fill in only if you want to change your password.') }}</p>
        <div class="mb-3">
            <label class="form-label" for="current_password">{{ __('Current password') }}</label>
            <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror">
            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">{{ __('New password') }}</label>
            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password_confirmation">{{ __('Confirm password') }}</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
        </div>

        <button class="btn btn-primary">{{ __('Save changes') }}</button>
    </form>
</div>
@endsection
