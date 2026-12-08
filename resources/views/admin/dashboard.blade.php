@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')

@section('content')
<div class="page-head">
    <div>
        <h1>Dashboard Admin</h1>
        <p>Ringkasan aspirasi &amp; pengaduan sarana sekolah</p>
    </div>
    <form method="GET" action="{{ route('admin.dashboard') }}" class="search">
        <span>🔍</span>
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari lokasi, kategori, atau status...">
    </form>
</div>

<div class="stats">
    <div class="stat menunggu">
        <div><div class="num">{{ $stat['menunggu'] }}</div><div class="lbl">Menunggu</div></div>
        <div class="ico">⏳</div>
    </div>
    <div class="stat proses">
        <div><div class="num">{{ $stat['proses'] }}</div><div class="lbl">Proses</div></div>
        <div class="ico">🔧</div>
    </div>
    <div class="stat selesai">
        <div><div class="num">{{ $stat['selesai'] }}</div><div class="lbl">Selesai</div></div>
        <div class="ico">✅</div>
    </div>
</div>

<div class="panel" style="min-height: 380px;">
    <h3>Daftar Aspirasi Terbaru</h3>

    @if ($data->count())
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Siswa</th>
                    <th>Lokasi</th>
                    <th>Kategori</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $a)
                    <tr>
                        <td>{{ str_pad($a->id, 2, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $a->nama_siswa }}</td>
                        <td>{{ $a->lokasi }}</td>
                        <td>{{ $a->kategori->nama ?? '-' }}</td>
                        <td><span class="badge {{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $data->links('partials.paginasi') }}
    @else
        <p style="color:var(--muted)">Tidak ada data.</p>
    @endif
</div>
@endsection