{{-- Rating bintang: $avg (boleh null), $count (opsional) --}}
@if ($avg)
    <span class="text-warning"><i class="bi bi-star-fill"></i></span>
    <strong>{{ number_format($avg, 1) }}</strong>
    @isset($count) <span class="text-muted small">({{ $count }} {{ __('reviews') }})</span> @endisset
@else
    <span class="text-muted small"><i class="bi bi-star"></i> {{ __('No reviews yet') }}</span>
@endif
