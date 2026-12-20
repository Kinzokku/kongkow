@extends('layouts.app')
@section('title', __('Play Together'))

@section('content')
@php
    $statusLabels = [
        'requested' => ['warning', __('Waiting for host approval')],
        'waitlisted' => ['info', __('On the waitlist, please pay your share')],
        'payment_submitted' => ['primary', __('Payment proof sent, waiting for host')],
        'joined' => ['success', __('You are in!')],
        'rejected' => ['secondary', __('Request declined')],
    ];
    $seats = $booking->seatsTaken();
@endphp

<a href="{{ route('open-plays.index') }}" class="small"><i class="bi bi-arrow-left"></i> {{ __('Play Together') }}</a>

<div class="row g-4 mt-1">
    {{-- Kiri: judul + deskripsi lengkap dari host --}}
    <div class="col-lg-8">
        <div class="card p-4 mb-4">
            <h1 class="h3 mb-3">@include('player.open-plays.title')</h1>

            <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom">
                @include('partials.avatar', ['user' => $booking->user])
                <div class="flex-grow-1">
                    <div class="small text-muted">{{ __('Hosted by') }}</div>
                    <div class="fw-semibold">{{ $booking->user->name }}</div>
                </div>
                @if (! $isOwner && $booking->user->whatsappUrl())
                    <a href="{{ $booking->user->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm"><i class="bi bi-whatsapp"></i> {{ __('Chat on WhatsApp') }}</a>
                @endif
            </div>

            <h2 class="h6 mb-2">{{ __('About this game') }}</h2>
            @if ($booking->open_play_description)
                {{-- pre-line: enter di deskripsi tetap jadi baris baru --}}
                <p class="mb-0" style="white-space: pre-line; font-size: .925rem; line-height: 1.75">{{ $booking->open_play_description }}</p>
            @else
                <p class="text-muted mb-0">{{ __('The host has not written a description yet.') }}</p>
            @endif
        </div>

        @if ($isOwner)
            {{-- Panel host: kelola permintaan --}}
            <div class="card p-4">
                <h2 class="h5">{{ __('Join requests') }}</h2>
                @forelse ($booking->participants->where('pivot.status', '!=', 'rejected') as $p)
                    <div class="d-flex gap-2 py-3 border-top">
                        @include('partials.avatar', ['user' => $p])
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $p->name }}</div>
                            @include('partials.status-badge', ['status' => $p->pivot->status])
                            @if ($p->pivot->proof)
                                <a href="{{ Storage::url($p->pivot->proof) }}" target="_blank" class="small ms-1"><i class="bi bi-image"></i> {{ __('View proof') }}</a>
                            @endif
                            @if ($p->pivot->note) <div class="small text-muted mt-1">"{{ $p->pivot->note }}"</div> @endif

                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @if ($p->pivot->status == 'requested')
                                    <form method="POST" action="{{ route('open-plays.decide', [$booking, $p]) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="action" value="waitlist">
                                        <button class="btn btn-sm btn-outline-primary">{{ __('Add to waitlist') }}</button>
                                    </form>
                                @endif
                                @if ($p->pivot->status == 'payment_submitted')
                                    <form method="POST" action="{{ route('open-plays.decide', [$booking, $p]) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="action" value="admit">
                                        <button class="btn btn-sm btn-success">{{ __('Admit') }}</button>
                                    </form>
                                @endif
                                @if ($p->pivot->status != 'joined')
                                    <form method="POST" action="{{ route('open-plays.decide', [$booking, $p]) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="action" value="reject">
                                        <button class="btn btn-sm btn-outline-danger">{{ __('Decline') }}</button>
                                    </form>
                                @endif
                                @if ($p->whatsappUrl())
                                    <a href="{{ $p->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-sm btn-link text-success"><i class="bi bi-whatsapp"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">{{ __('No requests yet. Share this page with friends who might want to play.') }}</p>
                @endforelse
            </div>
        @endif
    </div>

    {{-- Kanan: info resmi dari aplikasi + tombol gabung --}}
    <div class="col-lg-4">
        <div class="card p-4">
            <div class="mb-3">
                <div class="small text-muted">{{ __('Share per person') }}</div>
                <div class="fs-3 fw-bold text-primary">{{ rupiah($booking->pricePerPerson()) }}</div>
            </div>

            <ul class="list-unstyled mb-3">
                <li class="d-flex gap-2 mb-2">
                    <i class="bi bi-shop text-primary"></i>
                    <div>
                        <a href="{{ route('venues.show', $booking->table->venue) }}" class="fw-semibold">{{ $booking->table->venue->name }}</a>
                        <div class="small text-muted">{{ $booking->table->venue->address }}, {{ $booking->table->venue->city }}</div>
                    </div>
                </li>
                <li class="d-flex gap-2 mb-2"><i class="bi bi-calendar3 text-primary"></i> {{ $booking->date->translatedFormat('l, d F Y') }}</li>
                <li class="d-flex gap-2 mb-2"><i class="bi bi-clock text-primary"></i> {{ $booking->startHour() }}–{{ $booking->endHour() }} ({{ $booking->hours }} {{ __('hour') }})</li>
                <li class="d-flex gap-2 mb-2"><i class="bi bi-grid-3x3 text-primary"></i> {{ $booking->table->name }}</li>
                <li class="d-flex gap-2"><i class="bi bi-people text-primary"></i> {{ $seats }}/4 {{ __('players') }}, {{ 4 - $seats }} {{ __('seats left') }}</li>
            </ul>

            <div class="mb-3">@include('player.open-plays.seats')</div>

            @if ($isOwner)
                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline-primary w-100">{{ __('Edit title & description') }}</a>
            @else
                <hr>
                @if (! $myRequest)
                    @if ($seats < 4)
                        <form method="POST" action="{{ route('open-plays.request', $booking) }}">
                            @csrf
                            <button class="btn btn-primary w-100">{{ __('Join meet') }}</button>
                        </form>
                    @else
                        <button class="btn btn-secondary w-100" disabled>{{ __('Full') }}</button>
                    @endif
                @else
                    <div class="alert alert-{{ $statusLabels[$myRequest->pivot->status][0] }} py-2">{{ $statusLabels[$myRequest->pivot->status][1] }}</div>

                    @if (in_array($myRequest->pivot->status, ['waitlisted', 'payment_submitted']))
                        <p class="small">{{ __('Transfer :amount to the host, then upload a screenshot of the transfer.', ['amount' => rupiah($booking->pricePerPerson())]) }}</p>
                        <form method="POST" action="{{ route('open-plays.proof', $booking) }}" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="proof" accept="image/*" class="form-control mb-2 @error('proof') is-invalid @enderror">
                            @error('proof') <div class="invalid-feedback mb-2">{{ $message }}</div> @enderror
                            <input type="text" name="note" maxlength="255" class="form-control mb-2" placeholder="{{ __('Note for the host (optional)') }}">
                            <button class="btn btn-primary w-100">{{ $myRequest->pivot->status === 'payment_submitted' ? __('Replace proof') : __('Send payment proof') }}</button>
                        </form>
                    @endif

                    @if ($myRequest->pivot->status !== 'rejected')
                        <form method="POST" action="{{ route('open-plays.cancel', $booking) }}" class="mt-2" onsubmit="return confirm('{{ __('Leave this table?') }}')">
                            @csrf @method('DELETE')
                            <button class="btn btn-link text-danger btn-sm w-100">{{ $myRequest->pivot->status === 'joined' ? __('Leave table') : __('Cancel request') }}</button>
                        </form>
                    @endif
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
