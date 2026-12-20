{{-- Foto profil, atau inisial nama kalau belum upload foto --}}
@php $size = $size ?? 36; @endphp
@if ($user->avatar)
    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="rounded-circle border" width="{{ $size }}" height="{{ $size }}" style="object-fit: cover">
@else
    <span class="rounded-circle bg-light text-primary fw-bold border d-inline-flex align-items-center justify-content-center {{ $size > 60 ? 'fs-3' : 'small' }}"
          style="width: {{ $size }}px; height: {{ $size }}px">{{ $user->initials() }}</span>
@endif
