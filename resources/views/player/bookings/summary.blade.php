{{-- Ringkasan booking, dipakai di halaman detail & pembayaran --}}
<dl class="row mb-0 small">
    <dt class="col-5 text-muted fw-normal">{{ __('Booking code') }}</dt><dd class="col-7 fw-bold">{{ $booking->code }}</dd>
    <dt class="col-5 text-muted fw-normal">{{ __('Venue') }}</dt><dd class="col-7">{{ $booking->table->venue->name }}</dd>
    <dt class="col-5 text-muted fw-normal">{{ __('Table') }}</dt><dd class="col-7">{{ $booking->table->name }}</dd>
    <dt class="col-5 text-muted fw-normal">{{ __('Date') }}</dt><dd class="col-7">{{ $booking->date->translatedFormat('l, d M Y') }}</dd>
    <dt class="col-5 text-muted fw-normal">{{ __('Time') }}</dt><dd class="col-7">{{ $booking->startHour() }}–{{ $booking->endHour() }} ({{ $booking->hours }} {{ __('hour') }})</dd>
    <dt class="col-5 text-muted fw-normal">{{ __('Total') }}</dt><dd class="col-7 fw-bold text-primary">{{ rupiah($booking->total_price) }}</dd>
</dl>
