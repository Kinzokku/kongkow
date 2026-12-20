{{-- Tombol Edit + Hapus di baris tabel --}}
<div class="d-inline-flex gap-1">
    <a href="{{ $edit }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
    <form method="POST" action="{{ $delete }}" onsubmit="return confirm('{{ __('Are you sure you want to delete this?') }}')">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
    </form>
</div>
