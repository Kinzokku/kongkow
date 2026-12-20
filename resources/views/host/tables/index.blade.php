@extends('layouts.app')
@section('title', __('Tables'))

@section('content')
<a href="{{ route('host.venues.index') }}" class="small"><i class="bi bi-arrow-left"></i> {{ __('My Venues') }}</a>
<div class="d-flex justify-content-between align-items-center my-3">
    <h1 class="h3 mb-0">{{ __('Tables') }} · {{ $venue->name }}</h1>
    <a href="{{ route('host.venues.tables.create', $venue) }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> {{ __('Add table') }}</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>{{ __('Name') }}</th><th>{{ __('Type') }}</th><th>{{ __('Price per hour') }}</th><th>{{ __('Status') }}</th><th class="text-end">{{ __('Action') }}</th></tr></thead>
            <tbody>
                @forelse ($tables as $table)
                    <tr>
                        <td class="fw-semibold">{{ $table->name }}</td>
                        <td>{{ $table->type === 'vip' ? 'VIP' : __('Regular') }}</td>
                        <td>{{ rupiah($table->price_per_hour) }}</td>
                        <td><span class="badge text-bg-{{ $table->is_active ? 'success' : 'secondary' }}">{{ $table->is_active ? __('Active') : __('Inactive') }}</span></td>
                        <td class="text-end">@include('partials.row-actions', ['edit' => route('host.venues.tables.edit', [$venue, $table]), 'delete' => route('host.venues.tables.destroy', [$venue, $table])])</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('No tables yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
