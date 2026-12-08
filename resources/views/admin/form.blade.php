@extends('layouts.dashboard')
@section('title', 'Form Aspirasi')

@section('content')
<div class="page-head">
    <div>
        <h1>Form Aspirasi</h1>
        <p>Input aspirasi atas nama siswa</p>
    </div>
</div>

<div class="panel" style="max-width:700px;min-height:0">
    <form method="POST" action="{{ route('admin.store') }}">
        @csrf

        <div class="fg">
            <div>
                <label>Nama siswa</label>
                <input class="inp" name="nama_siswa" value="{{ old('nama_siswa') }}" required>
                @error('nama_siswa')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>NIS</label>
                <input class="inp" name="nis" value="{{ old('nis') }}">
                @error('nis')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="fg">
            <div>
                <label>Lokasi</label>
                <input class="inp" name="lokasi" value="{{ old('lokasi') }}" required placeholder="Contoh: Ruang Kelas XII RPL 1">
                @error('lokasi')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div>
                <label>Kategori</label>
                <select class="inp" name="kategori_id" required>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" @selected(old('kategori_id') == $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
                @error('kategori_id')<div class="err">{{ $message }}</div>@enderror
            </div>
        </div>

        <label>Judul aspirasi</label>
        <input class="inp" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Proyektor tidak menyala">
        @error('judul')<div class="err">{{ $message }}</div>@enderror

        <label>Deskripsi</label>
        <textarea class="inp" name="deskripsi" rows="4" placeholder="Jelaskan kondisi sarana...">{{ old('deskripsi') }}</textarea>

        <button class="btn-primary" style="margin-top:20px">Simpan aspirasi</button>
    </form>
</div>
@endsection