@extends('layouts.app')
@section('title', __('Edit amenity'))

@section('content')
<div class="card p-4 mx-auto" style="max-width: 480px">
    <h1 class="h5">{{ __('Edit amenity') }}</h1>
    <form method="POST" action="{{ route('admin.amenities.update', $amenity) }}">
        @csrf @method('PUT')
        <input type="text" name="name" value="{{ old('name', $amenity->name) }}" class="form-control mb-3 @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback mb-2">{{ $message }}</div> @enderror
        <div class="d-flex gap-2">
            <a href="{{ route('admin.amenities.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
            <button class="btn btn-primary">{{ __('Save') }}</button>
        </div>
    </form>
</div>
@endsection
