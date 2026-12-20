<div class="{{ $cols ?? 'col-12 col-md-6 col-lg-4' }}">
    <a href="{{ route('venues.show', $venue) }}" class="card h-100 text-decoration-none text-body">
        <img src="{{ $venue->photoUrl() }}" class="card-img-top venue-thumb" alt="{{ $venue->name }}">
        <div class="card-body">
            <h3 class="h6 mb-1">{{ $venue->name }}</h3>
            <p class="small mb-2">
                @include('venues.rating', ['avg' => $venue->reviews_avg_rating])
                <span class="text-muted">· <i class="bi bi-geo-alt"></i> {{ $venue->city }}</span>
            </p>
            @if ($venue->tables_min_price_per_hour)
                <p class="small mb-0 text-muted">{{ __('From') }} <strong class="text-primary fs-6">{{ rupiah($venue->tables_min_price_per_hour) }}</strong>/{{ __('hour') }}</p>
            @endif
        </div>
    </a>
</div>
