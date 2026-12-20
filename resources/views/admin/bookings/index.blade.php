@extends('layouts.app')
@section('title', __('All Bookings'))

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0">{{ __('All Bookings') }}</h1>
    <form>
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">{{ __('All statuses') }}</option>
            @foreach (['pending_payment' => __('Awaiting payment'), 'paid' => __('Paid'), 'checked_in' => __('Checked in'), 'completed' => __('Completed'), 'cancelled' => __('Cancelled')] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </form>
</div>

@include('partials.booking-table', ['showUser' => true])
<div class="mt-3">{{ $bookings->links() }}</div>
@endsection
