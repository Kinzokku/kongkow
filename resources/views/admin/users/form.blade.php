@extends('layouts.app')
@section('title', $user->exists ? __('Edit user') : __('Add user'))

@section('content')
<div class="card p-4 mx-auto" style="max-width: 640px">
    <h1 class="h5 mb-3">{{ $user->exists ? __('Edit user') : __('Add user') }}</h1>

    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">{{ __('Full name') }}</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">{{ __('Email') }}</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">{{ __('Phone number') }}</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror">
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('Role') }}</label>
            <select name="role" class="form-select @error('role') is-invalid @enderror">
                @foreach (['player' => __('Player'), 'host' => __('Venue Host')] as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user->role ?? 'player') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('Password') }}</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
            @if ($user->exists) <div class="form-text">{{ __('Leave empty to keep the current password.') }}</div> @endif
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check form-switch mb-3">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $user->is_active))>
            <label class="form-check-label" for="is_active">{{ __('Active account') }}</label>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            <button class="btn btn-primary">{{ __('Save') }}</button>
        </div>
    </form>
</div>
@endsection
