{{-- Pencarian ringkas: nama + kota --}}
<form action="{{ route('venues.index') }}" class="d-flex flex-wrap flex-sm-nowrap gap-2" role="search">
    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('Search venue name...') }}" aria-label="{{ __('Search venue name...') }}">
    <select name="city" class="form-select w-auto flex-grow-1 flex-sm-grow-0" aria-label="{{ __('City') }}">
        <option value="">{{ __('All cities') }}</option>
        @foreach ($cities as $city)
            <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
        @endforeach
    </select>
    <button class="btn btn-warning fw-semibold px-3"><i class="bi bi-search"></i><span class="visually-hidden">{{ __('Search') }}</span></button>
</form>
