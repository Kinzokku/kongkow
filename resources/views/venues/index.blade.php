@extends('layouts.app')
@section('title', __('Find a venue'))

@section('content')
<div class="row g-4">
    {{-- Panel filter --}}
    <aside class="col-lg-3">
        <form class="card p-3 position-sticky" style="top: 5rem">{{-- 5rem = di bawah navbar --}}
            <h1 class="h5 mb-3">{{ __('Find a venue') }}</h1>

            <label class="form-label small fw-semibold" for="q">{{ __('Venue name') }}</label>
            <input type="search" name="q" id="q" value="{{ request('q') }}" class="form-control form-control-sm mb-3" placeholder="{{ __('Search venue name...') }}">

            <label class="form-label small fw-semibold" for="city">{{ __('City') }}</label>
            <select name="city" id="city" class="form-select form-select-sm mb-3">
                <option value="">{{ __('All cities') }}</option>
                @foreach ($cities as $city)
                    <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                @endforeach
            </select>

            <label class="form-label small fw-semibold">{{ __('Price per hour') }}</label>
            <div class="d-flex gap-2 mb-3">
                <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control form-control-sm" placeholder="{{ __('Min') }}" aria-label="{{ __('Min price / hour') }}">
                <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control form-control-sm" placeholder="{{ __('Max') }}" aria-label="{{ __('Max price / hour') }}">
            </div>

            <input type="hidden" name="sort" value="{{ request('sort', 'popular') }}">
            <button class="btn btn-primary btn-sm w-100">{{ __('Apply') }}</button>
            @if (request()->hasAny(['q', 'city', 'min_price', 'max_price']))
                <a href="{{ route('venues.index') }}" class="btn btn-link btn-sm w-100">{{ __('Reset filters') }}</a>
            @endif
        </form>
    </aside>

    {{-- Hasil --}}
    <section class="col-lg-9">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="text-muted">{{ $venues->total() }} {{ __('venues found') }}</div>
            <form class="d-flex align-items-center gap-2">
                @foreach (['q', 'city', 'min_price', 'max_price'] as $keep)
                    @if (request($keep)) <input type="hidden" name="{{ $keep }}" value="{{ request($keep) }}"> @endif
                @endforeach
                <label class="small text-muted text-nowrap" for="sort">{{ __('Sort by') }}</label>
                <select name="sort" id="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach (['popular' => __('Most popular'), 'rating' => __('Highest rating'), 'cheapest' => __('Lowest price'), 'priciest' => __('Highest price')] as $value => $label)
                        <option value="{{ $value }}" @selected(request('sort', 'popular') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="row g-3">
            @forelse ($venues as $venue)
                @include('venues.card', ['cols' => 'col-12 col-sm-6 col-xl-4'])
            @empty
                <div class="col-12">
                    <div class="card p-5 text-center text-muted">
                        {{ __('No venues match your search.') }}
                        <div><a href="{{ route('venues.index') }}" class="btn btn-outline-primary btn-sm mt-3">{{ __('Reset filters') }}</a></div>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $venues->links() }}</div>
    </section>
</div>
@endsection
