{{-- Judul Main Bareng dari host. Kalau host belum isi, pakai nama venue --}}
{{ $booking->open_play_title ?: __('Play Together at :venue', ['venue' => $booking->table->venue->name]) }}
