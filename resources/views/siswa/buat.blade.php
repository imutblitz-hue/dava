@extends('layouts.dashboard')
@section('title', 'Buat Aspirasi Baru')

@section('content')
<div class="page-head">
    <div>
        <h1>Buat Aspirasi Baru</h1>
        <p>Laporkan kerusakan atau kebutuhan sarana sekolah</p>
    </div>
</div>

<div class="panel" style="max-width:700px;min-height:0">
    <form method="POST" action="{{ route('siswa.store') }}" enctype="multipart/form-data">
        @csrf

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

        <label>Foto yang diadukan</label>
        <input class="inp" type="file" name="foto" id="foto" accept="image/*" required>
        <div class="hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
        <img id="preview" class="preview" alt="Pratinjau foto">
        @error('foto')<div class="err">{{ $message }}</div>@enderror

        <button class="btn-primary" style="margin-top:20px">Kirim aspirasi</button>
    </form>
</div>

<script>
    document.getElementById('foto').addEventListener('change', function () {
        const img = document.getElementById('preview');
        const file = this.files[0];
        if (file) {
            img.src = URL.createObjectURL(file);
            img.style.display = 'block';
        } else {
            img.style.display = 'none';
        }
    });
</script>
@endsection