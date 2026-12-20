@extends('layouts.app')
@section('title', $table->exists ? __('Edit table') : __('Add table'))

@section('content')
<div class="card p-4 mx-auto" style="max-width: 520px">
    <h1 class="h5 mb-3">{{ $table->exists ? __('Edit table') : __('Add table') }} · {{ $venue->name }}</h1>

    <form method="POST" action="{{ $table->exists ? route('host.venues.tables.update', [$venue, $table]) : route('host.venues.tables.store', $venue) }}">
        @csrf
        @if ($table->exists) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">{{ __('Table name') }}</label>
            <input type="text" name="name" value="{{ old('name', $table->name) }}" class="form-control @error('name') is-invalid @enderror" placeholder="{{ __('e.g. Table 1') }}">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('Type') }}</label>
            <select name="type" class="form-select @error('type') is-invalid @enderror">
                <option value="regular" @selected(old('type', $table->type) === 'regular')>{{ __('Regular') }}</option>
                <option value="vip" @selected(old('type', $table->type) === 'vip')>VIP</option>
            </select>
            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('Price per hour') }}</label>
            <div class="input-group has-validation">
                <span class="input-group-text">Rp</span>
                <input type="number" name="price_per_hour" value="{{ old('price_per_hour', $table->price_per_hour) }}" class="form-control @error('price_per_hour') is-invalid @enderror">
                @error('price_per_hour') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-check form-switch mb-3">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $table->is_active))>
            <label class="form-check-label" for="is_active">{{ __('Available for booking') }}</label>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('host.venues.tables.index', $venue) }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            <button class="btn btn-primary">{{ __('Save') }}</button>
        </div>
    </form>
</div>
@endsection
