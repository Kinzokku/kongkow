@extends('layouts.app')
@section('title', __('Manage Users'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ __('Manage Users') }}</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> {{ __('Add user') }}</a>
</div>

<form class="row g-2 mb-3">
    <div class="col-md-5"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('Search name or email') }}"></div>
    <div class="col-8 col-md-3">
        <select name="role" class="form-select">
            <option value="">{{ __('All roles') }}</option>
            @foreach (['player' => __('Player'), 'host' => __('Venue Host')] as $value => $label)
                <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-4 col-md-auto"><button class="btn btn-primary w-100 px-4">{{ __('Filter') }}</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>{{ __('Name') }}</th><th>{{ __('Role') }}</th><th>{{ __('Status') }}</th><th class="text-end">{{ __('Action') }}</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong><div class="small text-muted">{{ $user->email }}</div></td>
                        <td>{{ ['player' => __('Player'), 'host' => __('Venue Host')][$user->role] }}</td>
                        <td>
                            <span class="badge text-bg-{{ $user->is_active ? 'success' : 'secondary' }}">{{ $user->is_active ? __('Active') : __('Inactive') }}</span>
                        </td>
                        <td class="text-end">@include('partials.row-actions', ['edit' => route('admin.users.edit', $user), 'delete' => route('admin.users.destroy', $user)])</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">{{ __('No data yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
