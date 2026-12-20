@extends('layouts.app')
@section('title', $venue->name)

@section('content')
{{-- Info venue --}}
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <img src="{{ $venue->photoUrl() }}" class="img-fluid rounded w-100" style="max-height: 360px; object-fit: cover" alt="{{ $venue->name }}">
    </div>
    <div class="col-lg-5">
        <h1 class="h3 mb-1">{{ $venue->name }}</h1>
        <p class="mb-2">
            @include('venues.rating', ['avg' => $avgRating, 'count' => $reviews->total()])
        </p>
        <p class="text-muted mb-3">
            <i class="bi bi-geo-alt"></i> {{ $venue->address }}, {{ $venue->city }}<br>
            <i class="bi bi-clock"></i> {{ __('Open') }} {{ $venue->openHour() }}–{{ $venue->closeHour() }}
        </p>
        @if ($venue->description) <p>{{ $venue->description }}</p> @endif

        <h2 class="h6">{{ __('Amenities') }}</h2>
        <div class="mb-3">
            @forelse ($venue->amenities as $amenity)
                <span class="badge rounded-pill text-bg-light border"><i class="bi bi-check2"></i> {{ $amenity->name }}</span>
            @empty
                <span class="small text-muted">-</span>
            @endforelse
        </div>

        <h2 class="h6">{{ __('Booking rules') }}</h2>
        <ul class="small text-muted ps-3 mb-0">
            <li>{{ __('Bookings are per hour, within opening hours.') }}</li>
            <li>{{ __('Unpaid bookings can still be cancelled.') }}</li>
            <li>{{ __('Paid bookings cannot be cancelled or refunded.') }}</li>
            <li>{{ __('Show your booking code to the staff when you arrive.') }}</li>
        </ul>
    </div>
</div>

{{-- Pilih jadwal --}}
<h2 class="h5 mb-2">{{ __('Choose a schedule') }}</h2>

{{-- Strip tanggal: 14 hari ke depan --}}
<div class="d-flex gap-2 overflow-auto pb-2 mb-3">
    @for ($i = 0; $i < 14; $i++)
        @php $day = today()->addDays($i); @endphp
        <a href="{{ route('venues.show', [$venue, 'date' => $day->toDateString()]) }}#schedule"
           class="btn {{ $day->isSameDay($date) ? 'btn-primary' : 'btn-light border' }} text-center text-nowrap px-2" style="min-width: 64px">
            <div class="small">{{ $i === 0 ? __('Today') : $day->translatedFormat('D') }}</div>
            <div class="fs-5 fw-bold">{{ $day->format('d') }}</div>
            <div class="small">{{ $day->translatedFormat('M') }}</div>
        </a>
    @endfor
</div>

<p id="schedule" class="small text-muted">{{ __('Click a free hour to choose the start time. Grey hours are booked or already past.') }}</p>

@php $canBook = auth()->check() && auth()->user()->isPlayer(); @endphp

@forelse ($tables as $table)
    <div class="card p-3 mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
            <div>
                <strong>{{ $table->name }}</strong>
                @foreach ($bookings->where('mahjong_table_id', $table->id)->sortBy('start_time') as $b)
                    <div class="small text-muted">{{ __('Booked') }}: {{ $b->startHour() }}–{{ $b->endHour() }}</div>
                @endforeach
            </div>
            <span class="fw-semibold text-primary">{{ rupiah($table->price_per_hour) }}<small class="text-muted fw-normal">/{{ __('hour') }}</small></span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @foreach ($slots[$table->id] as $time => $state)
                <button type="button" class="slot btn btn-sm {{ $state == 'free' ? 'btn-outline-primary' : 'btn-light text-muted' }} {{ $state == 'booked' ? 'text-decoration-line-through' : '' }}"
                        data-slot="{{ $table->id }}-{{ $time }}" data-state="{{ $state }}"
                        data-table="{{ $table->id }}" data-table-name="{{ $table->name }}"
                        data-time="{{ $time }}" data-price="{{ $table->price_per_hour }}"
                        @disabled($state !== 'free' || ! $canBook)>
                    {{ $time }}
                </button>
            @endforeach
        </div>
    </div>
@empty
    <div class="card p-4 text-center text-muted">{{ __('This venue has no tables yet.') }}</div>
@endforelse

@guest
    <div class="alert alert-info"><i class="bi bi-info-circle"></i> {{ __('Log in as a player to book.') }} <a href="{{ route('login') }}">{{ __('Login') }}</a></div>
@else
    @unless ($canBook)
        <div class="alert alert-secondary small">{{ __('Only player accounts can make bookings.') }}</div>
    @endunless
@endguest

@if ($errors->any())
    <div class="alert alert-danger">@foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach</div>
@endif

{{-- Ulasan --}}
<h2 class="h5 mt-4 mb-3" id="reviews">{{ __('Reviews') }}</h2>
@if ($reviews->total() > 0)
    {{-- Ringkasan: rata-rata + jumlah per bintang --}}
    <div class="card p-3 mb-3">
        <div class="row align-items-center g-3">
            <div class="col-sm-3 text-center">
                <div class="display-5 fw-bold">{{ number_format($avgRating, 1) }}</div>
                <div class="text-warning">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= round($avgRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                </div>
                <div class="small text-muted">{{ $reviews->total() }} {{ __('reviews') }}</div>
            </div>
            <div class="col-sm-9">
                @foreach ($ratingCounts as $star => $count)
                    <div class="d-flex align-items-center gap-2 small">
                        <span style="width: 12px">{{ $star }}</span>
                        <div class="progress flex-grow-1" style="height: 8px">
                            <div class="progress-bar bg-warning" style="width: {{ $count / $reviews->total() * 100 }}%"></div>
                        </div>
                        <span class="text-muted" style="width: 24px">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Daftar ulasan --}}
    <div class="card mb-2">
        @foreach ($reviews as $review)
            <div class="d-flex gap-3 p-3 {{ ! $loop->last ? 'border-bottom' : '' }}">
                @include('partials.avatar', ['user' => $review->user])
                <div>
                    <div class="fw-semibold">{{ $review->user->name }}</div>
                    <div class="small">
                        <span class="text-warning">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </span>
                        <span class="text-muted ms-1">{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                    @if ($review->comment) <p class="mb-0 mt-1">{{ $review->comment }}</p> @endif
                </div>
            </div>
        @endforeach
    </div>
    {{ $reviews->fragment('reviews')->links() }}
@else
    <p class="text-muted small">{{ __('No reviews yet.') }}</p>
@endif

{{-- Bar "Jadwal Dipilih" (muncul setelah klik slot) --}}
@if ($canBook)
    <form method="POST" action="{{ route('bookings.store') }}" id="booking-bar" class="fixed-bottom bg-white border-top shadow d-none">
        @csrf
        <input type="hidden" name="date" value="{{ $date->toDateString() }}">
        <input type="hidden" name="mahjong_table_id" id="f-table">
        <input type="hidden" name="start_time" id="f-start">

        <div class="container d-flex flex-wrap align-items-center gap-3 py-2">
            <div class="flex-grow-1">
                <div class="small text-muted">{{ __('Selected schedule') }} · {{ $date->translatedFormat('D, d M') }}</div>
                <strong id="sel-text"></strong>
            </div>
            <div>
                <label class="small text-muted" for="f-hours">{{ __('Duration') }}</label>
                <select name="hours" id="f-hours" class="form-select form-select-sm">
                    @for ($h = 1; $h <= 6; $h++)
                        <option value="{{ $h }}">{{ $h }} {{ __('hour') }}</option>
                    @endfor
                </select>
            </div>
            <div class="form-check small mb-0">
                <input type="checkbox" name="is_open_play" value="1" class="form-check-input" id="open_play">
                <label class="form-check-label" for="open_play">{{ __('Open for Play Together') }}</label>
            </div>
            <div class="text-end">
                <div class="small text-muted">{{ __('Total') }}</div>
                <strong class="fs-5 text-primary" id="sel-total"></strong>
            </div>
            <button class="btn btn-primary">{{ __('Book now') }}</button>
        </div>
    </form>

    <script>
        // Klik jam yang kosong untuk memilih jam mulai, lalu pilih durasi di bar bawah
        var price = 0;
        var buttons = document.querySelectorAll('.slot');

        for (var i = 0; i < buttons.length; i++) {
            buttons[i].addEventListener('click', function () {
                // Hapus tanda pilih dari jam sebelumnya
                for (var j = 0; j < buttons.length; j++) {
                    buttons[j].classList.remove('active');
                }
                this.classList.add('active');

                document.getElementById('f-table').value = this.dataset.table;
                document.getElementById('f-start').value = this.dataset.time;
                document.getElementById('sel-text').textContent = this.dataset.tableName + ', ' + this.dataset.time;
                price = this.dataset.price;

                document.getElementById('booking-bar').classList.remove('d-none');
                updateTotal();
            });
        }

        document.getElementById('f-hours').addEventListener('change', updateTotal);

        function updateTotal() {
            var hours = document.getElementById('f-hours').value;
            document.getElementById('sel-total').textContent = 'Rp ' + (price * hours).toLocaleString('id-ID');
        }
    </script>
<div style="height: 90px"></div>{{-- ruang untuk bar booking --}}
@endif
@endsection
