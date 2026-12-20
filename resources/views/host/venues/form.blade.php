@extends('layouts.app')
@section('title', $venue->exists ? __('Edit venue') : __('Add venue'))

@section('content')
<div class="card p-4 mx-auto" style="max-width: 760px">
    <h1 class="h5 mb-3">{{ $venue->exists ? __('Edit venue') : __('Add venue') }}</h1>

    {{-- enctype wajib supaya bisa upload file --}}
    <form method="POST" enctype="multipart/form-data"
          action="{{ $venue->exists ? route('host.venues.update', $venue) : route('host.venues.store') }}">
        @csrf
        @if ($venue->exists) @method('PUT') @endif

        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label">{{ __('Venue name') }}</label>
                <input type="text" name="name" value="{{ old('name', $venue->name) }}" class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">{{ __('City') }}</label>
                <input type="text" name="city" value="{{ old('city', $venue->city) }}" class="form-control @error('city') is-invalid @enderror">
                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('Address') }}</label>
            <input type="text" name="address" value="{{ old('address', $venue->address) }}" class="form-control @error('address') is-invalid @enderror">
            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('Description') }}</label>
            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $venue->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-6 mb-3">
                <label class="form-label">{{ __('Opening time') }}</label>
                <input type="time" step="3600" name="open_time" value="{{ old('open_time', $venue->open_time ? $venue->openHour() : '') }}" class="form-control @error('open_time') is-invalid @enderror">
                @error('open_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-6 mb-3">
                <label class="form-label">{{ __('Closing time') }}</label>
                <input type="time" step="3600" name="close_time" value="{{ old('close_time', $venue->close_time ? $venue->closeHour() : '') }}" class="form-control @error('close_time') is-invalid @enderror">
                @error('close_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label d-block">{{ __('Amenities') }}</label>
            @php $selected = old('amenities', $venue->amenities->pluck('id')->all()); @endphp
            @foreach ($amenities as $amenity)
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" id="amenity-{{ $amenity->id }}" class="form-check-input" @checked(in_array($amenity->id, $selected))>
                    <label class="form-check-label" for="amenity-{{ $amenity->id }}">{{ $amenity->name }}</label>
                </div>
            @endforeach
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('Photo') }} <small class="text-muted">({{ __('optional, max 2 MB') }})</small></label>
            @if ($venue->photo)
                <img src="{{ $venue->photoUrl() }}" class="d-block rounded mb-2" style="max-height: 120px" alt="">
            @endif
            <input type="file" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        @unless ($venue->exists)
            <div class="alert alert-info small"><i class="bi bi-info-circle"></i> {{ __('New venues will appear to players after being approved by the admin.') }}</div>
        @endunless

        <div class="d-flex gap-2">
            <a href="{{ route('host.venues.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            <button class="btn btn-primary">{{ __('Save') }}</button>
        </div>
    </form>
</div>
@endsection
