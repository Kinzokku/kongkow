{{-- Tabel booking, dipakai admin & host. $actions (opsional) = nama partial untuk kolom aksi --}}
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('Code') }}</th>
                    @if ($showUser ?? false) <th>{{ __('Player') }}</th> @endif
                    <th>{{ __('Venue / Table') }}</th>
                    <th>{{ __('Schedule') }}</th>
                    <th>{{ __('Total') }}</th>
                    <th>{{ __('Status') }}</th>
                    @isset($actions) <th class="text-end">{{ __('Action') }}</th> @endisset
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="fw-semibold">{{ $booking->code }}</td>
                        @if ($showUser ?? false) <td>{{ $booking->user->name }}</td> @endif
                        <td>{{ $booking->table->venue->name }}<div class="small text-muted">{{ $booking->table->name }}</div></td>
                        <td>{{ $booking->date->translatedFormat('d M Y') }}<div class="small text-muted">{{ $booking->startHour() }}–{{ $booking->endHour() }}</div></td>
                        <td>{{ rupiah($booking->total_price) }}</td>
                        <td>@include('partials.status-badge', ['status' => $booking->status])</td>
                        @isset($actions) <td class="text-end">@include($actions)</td> @endisset
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">{{ __('No bookings yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
