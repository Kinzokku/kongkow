@extends('layouts.app')
@section('title', __('Manage Venues'))

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0">{{ __('Manage Venues') }}</h1>
    <div class="btn-group btn-group-sm">
        @foreach (['' => __('All'), 'pending' => __('Pending'), 'approved' => __('Approved'), 'rejected' => __('Rejected')] as $value => $label)
            <a href="{{ route('admin.venues.index', ['status' => $value ?: null]) }}" class="btn {{ request('status', '') === $value ? 'btn-primary' : 'btn-outline-primary' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>{{ __('Venue') }}</th><th>{{ __('Host') }}</th><th>{{ __('Tables') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
            <tbody>
                @forelse ($venues as $venue)
                    <tr>
                        <td><strong>{{ $venue->name }}</strong><div class="small text-muted">{{ $venue->city }}</div></td>
                        <td>{{ $venue->host->name }}</td>
                        <td>{{ $venue->tables_count }}</td>
                        <td>@include('partials.status-badge', ['status' => $venue->status])</td>
                        <td>@include('admin.venues.actions')</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('No data yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $venues->links() }}</div>
@endsection
