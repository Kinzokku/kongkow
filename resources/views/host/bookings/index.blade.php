@extends('layouts.app')
@section('title', __('Incoming Bookings'))

@section('content')
<h1 class="h3 mb-3">{{ __('Incoming Bookings') }}</h1>

<form class="row g-2 mb-3">
    <div class="col-6 col-md-3"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
    <div class="col-6 col-md-3">
        <select name="status" class="form-select">
            <option value="">{{ __('All statuses') }}</option>
            @foreach (['pending_payment' => __('Awaiting payment'), 'paid' => __('Paid'), 'checked_in' => __('Checked in'), 'completed' => __('Completed'), 'cancelled' => __('Cancelled')] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-auto d-flex gap-2">
        <button class="btn btn-primary px-4">{{ __('Filter') }}</button>
        <a href="{{ route('host.bookings.index') }}" class="btn btn-outline-secondary">{{ __('Reset') }}</a>
    </div>
</form>

@include('partials.booking-table', ['showUser' => true, 'actions' => 'host.bookings.actions'])
<div class="mt-3">{{ $bookings->links() }}</div>
@endsection
