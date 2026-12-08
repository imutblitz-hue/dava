@extends('layouts.dashboard')
@section('title', 'Status Aspirasi Saya')

@section('content')
<div class="page-head">
    <div>
        <h1>Status Aspirasi Saya</h1>
        <p>Pantau perkembangan laporanmu</p>
    </div>
    <a href="{{ route('siswa.buat') }}" class="btn-primary">+ Buat Aspirasi Baru</a>
</div>

<div class="panel" style="min-height:0;overflow-x:auto">
    @if ($data->count())
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Lokasi</th>
                    <th>Kategori</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $a)
                    <tr>
                        <td>@include('partials.foto', ['foto' => $a->foto])</td>
                        <td>{{ $a->created_at->format('d M Y') }}</td>
                        <td>{{ $a->judul }}</td>
                        <td>{{ $a->lokasi }}</td>
                        <td>{{ $a->kategori->nama ?? '-' }}</td>
                        <td><span class="badge {{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $data->links('partials.paginasi') }}
    @else
        <p style="color:var(--muted)">Belum ada aspirasi. Klik "Buat Aspirasi Baru" untuk mulai.</p>
    @endif
</div>
@endsection