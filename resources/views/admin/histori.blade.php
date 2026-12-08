@extends('layouts.dashboard')
@section('title', 'Histori & Umpan Balik')

@section('content')
<div class="page-head">
    <div>
        <h1>Histori &amp; Umpan Balik</h1>
        <p>Riwayat seluruh aspirasi</p>
    </div>
</div>

<div class="panel" style="min-height:0">
    @forelse ($data as $a)
        <div class="feedback-row" style="display:flex;gap:16px;align-items:flex-start">
            @if ($a->foto)
                <div>@include('partials.foto', ['foto' => $a->foto])</div>
            @endif
            <div style="flex:1;min-width:0">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <strong>{{ $a->judul }}</strong>
                    <span class="badge {{ $a->status }}">{{ ucfirst($a->status) }}</span>
                </div>
                <span>{{ $a->nama_siswa }} · {{ $a->lokasi }} · {{ $a->created_at->format('d M Y') }}</span><br>
                <span>{{ $a->umpan_balik ? '💬 ' . $a->umpan_balik : 'Belum ada umpan balik' }}</span>
            </div>
        </div>
    @empty
        <p style="color:var(--muted)">Belum ada histori.</p>
    @endforelse

    {{ $data->links('partials.paginasi') }}
</div>
@endsection