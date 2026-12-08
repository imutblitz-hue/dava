@extends('layouts.dashboard')
@section('title', 'Dashboard Siswa')

@section('content')
<div class="page-head">
    <div>
        <h1>Dashboard Saya</h1>
        <p>Pantau aspirasi yang sudah kamu ajukan</p>
    </div>
    <a href="{{ route('siswa.buat') }}" class="btn-primary">+ Buat Aspirasi Baru</a>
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

<div class="panels">
    <div class="panel">
        <h3>Aspirasi yang Pernah Diajukan</h3>
        @forelse ($aspirasi as $a)
            <div class="list-row">
                <span>{{ $a->judul }}</span>
                <span class="badge {{ $a->status }}">{{ ucfirst($a->status) }}</span>
            </div>
        @empty
            <p style="color:var(--muted)">Belum ada aspirasi.</p>
        @endforelse
    </div>

    <div class="panel">
        <h3>Umpan Balik Terbaru</h3>
        @forelse ($umpanBalik as $u)
            <div class="feedback-row">
                <strong>{{ $u->judul }}</strong>
                <span>{{ $u->umpan_balik }}</span>
            </div>
        @empty
            <p style="color:var(--muted)">Belum ada umpan balik.</p>
        @endforelse
    </div>
</div>
@endsection