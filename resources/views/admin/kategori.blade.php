@extends('layouts.dashboard')
@section('title', 'Kategori')

@section('content')
<div class="page-head">
    <div>
        <h1>Kategori</h1>
        <p>Kelola kategori aspirasi</p>
    </div>
</div>

<div class="panel" style="max-width:560px;min-height:0;margin-bottom:22px">
    <form method="POST" action="{{ route('admin.kategori.store') }}" style="display:flex;gap:10px">
        @csrf
        <input class="inp" name="nama" required placeholder="Nama kategori baru">
        <button class="btn-sm" style="padding:0 20px">Tambah</button>
    </form>
    @error('nama')<div class="err">{{ $message }}</div>@enderror
</div>

<div class="panel" style="max-width:560px;min-height:0">
    @forelse ($kategoris as $k)
        <div class="list-row">
            <span>🏷️ {{ $k->nama }} <small style="color:var(--muted)">({{ $k->aspirasis_count }} aspirasi)</small></span>
            <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
                @csrf @method('DELETE')
                <button class="btn-sm btn-red">Hapus</button>
            </form>
        </div>
    @empty
        <p style="color:var(--muted)">Belum ada kategori.</p>
    @endforelse
</div>
@endsection