{{-- Badge warna untuk status booking / venue / peserta Main Bareng. Pakai: @include('partials.status-badge', ['status' => $booking->status]) --}}
@php
    $colors = [
        'pending_payment' => 'warning', 'paid' => 'info', 'checked_in' => 'primary',
        'completed' => 'success', 'cancelled' => 'secondary',
        'pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger',
        'requested' => 'warning', 'waitlisted' => 'info', 'payment_submitted' => 'primary', 'joined' => 'success',
    ];
    $labels = [
        'pending_payment' => __('Awaiting payment'), 'paid' => __('Paid'), 'checked_in' => __('Checked in'),
        'completed' => __('Completed'), 'cancelled' => __('Cancelled'),
        'pending' => __('Pending'), 'approved' => __('Approved'), 'rejected' => __('Rejected'),
        'requested' => __('Requested'), 'waitlisted' => __('Waitlist'), 'payment_submitted' => __('Proof sent'), 'joined' => __('Joined'),
    ];
@endphp
<span class="badge text-bg-{{ $colors[$status] ?? 'light' }}">{{ $labels[$status] ?? $status }}</span>
