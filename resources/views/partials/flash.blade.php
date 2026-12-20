@foreach (['success' => 'check-circle', 'error' => 'exclamation-triangle'] as $type => $icon)
    @if (session($type))
        <div class="alert alert-{{ $type === 'error' ? 'danger' : 'success' }} alert-dismissible fade show">
            <i class="bi bi-{{ $icon }}"></i> {{ session($type) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
@endforeach
