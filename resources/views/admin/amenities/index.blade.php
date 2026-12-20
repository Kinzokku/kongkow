@extends('layouts.app')
@section('title', __('Manage Amenities'))

@section('content')
<h1 class="h3 mb-3">{{ __('Manage Amenities') }}</h1>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-3">
            <h2 class="h6">{{ __('Add amenity') }}</h2>
            <form method="POST" action="{{ route('admin.amenities.store') }}">
                @csrf
                <input type="text" name="name" value="{{ old('name') }}" class="form-control mb-2 @error('name') is-invalid @enderror" placeholder="{{ __('e.g. Air conditioning') }}">
                @error('name') <div class="invalid-feedback mb-2">{{ $message }}</div> @enderror
                <button class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> {{ __('Add') }}</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>{{ __('Name') }}</th><th>{{ __('Used by') }}</th><th class="text-end">{{ __('Action') }}</th></tr></thead>
                    <tbody>
                        @forelse ($amenities as $amenity)
                            <tr>
                                <td>{{ $amenity->name }}</td>
                                <td>{{ $amenity->venues_count }} {{ __('venues') }}</td>
                                <td class="text-end">@include('partials.row-actions', ['edit' => route('admin.amenities.edit', $amenity), 'delete' => route('admin.amenities.destroy', $amenity)])</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">{{ __('No data yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $amenities->links() }}</div>
    </div>
</div>
@endsection
