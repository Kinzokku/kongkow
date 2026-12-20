{{-- Tombol setujui / tolak venue --}}
<div class="d-flex gap-1">
    @if ($venue->status != 'approved')
        <form method="POST" action="{{ route('admin.venues.status', $venue) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="approved">
            <button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> {{ __('Approve') }}</button>
        </form>
    @endif
    @if ($venue->status != 'rejected')
        <form method="POST" action="{{ route('admin.venues.status', $venue) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="rejected">
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> {{ __('Reject') }}</button>
        </form>
    @endif
</div>
