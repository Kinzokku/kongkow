{{-- Tombol ubah status booking untuk host: paid -> check in -> selesai --}}
@if ($booking->status == 'paid')
    <form method="POST" action="{{ route('host.bookings.status', $booking) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="checked_in">
        <button class="btn btn-sm btn-primary text-nowrap"><i class="bi bi-box-arrow-in-right"></i> {{ __('Check in') }}</button>
    </form>
@elseif ($booking->status == 'checked_in')
    <form method="POST" action="{{ route('host.bookings.status', $booking) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="completed">
        <button class="btn btn-sm btn-primary text-nowrap"><i class="bi bi-check2-all"></i> {{ __('Complete') }}</button>
    </form>
@endif
