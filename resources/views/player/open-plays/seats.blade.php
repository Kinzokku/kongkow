{{-- Pemain di meja: host + peserta yang sudah diterima, sisanya kursi kosong --}}
@php $joined = $booking->participants->where('pivot.status', 'joined'); @endphp
<div class="d-flex gap-1">
    @include('partials.avatar', ['user' => $booking->user])
    @foreach ($joined as $player)
        @include('partials.avatar', ['user' => $player])
    @endforeach
    @for ($i = $joined->count() + 1; $i < 4; $i++)
        <span class="rounded-circle border bg-white text-secondary d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px"><i class="bi bi-plus"></i></span>
    @endfor
</div>
