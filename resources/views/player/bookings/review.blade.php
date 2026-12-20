{{-- Form ulasan untuk booking yang sudah selesai --}}
<hr>
<h2 class="h6">{{ __('Your review') }}</h2>
@php $review = $booking->review; @endphp
<form method="POST" action="{{ $review ? route('reviews.update', $review) : route('reviews.store', $booking) }}">
    @csrf
    @if ($review) @method('PUT') @endif

    <div class="mb-2">
        @for ($i = 1; $i <= 5; $i++)
            <input type="radio" class="btn-check" name="rating" value="{{ $i }}" id="star{{ $i }}" @checked(old('rating', $review->rating ?? null) == $i)>
            <label class="btn btn-sm btn-outline-warning" for="star{{ $i }}">{{ $i }} <i class="bi bi-star-fill"></i></label>
        @endfor
    </div>
    @error('rating') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

    <textarea name="comment" rows="2" class="form-control mb-2 @error('comment') is-invalid @enderror" placeholder="{{ __('How was the venue?') }}">{{ old('comment', $review->comment ?? '') }}</textarea>
    @error('comment') <div class="invalid-feedback mb-2">{{ $message }}</div> @enderror

    <button class="btn btn-sm btn-primary">{{ $review ? __('Update review') : __('Send review') }}</button>
</form>
@if ($review)
    <form method="POST" action="{{ route('reviews.destroy', $review) }}" class="mt-1" onsubmit="return confirm('{{ __('Are you sure you want to delete this?') }}')">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-link text-danger p-0">{{ __('Delete review') }}</button>
    </form>
@endif
