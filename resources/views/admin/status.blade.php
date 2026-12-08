@extends('layouts.dashboard')
@section('title', 'Status Penyelesaian')

@section('content')
<div class="page-head">
    <div>
        <h1>Status Penyelesaian</h1>
        <p>Ubah status dan beri umpan balik</p>
    </div>
</div>

<div class="panel" style="min-height:0;overflow-x:auto">
    @if ($data->count())
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Siswa</th>
                    <th>Aspirasi</th>
                    <th>Status</th>
                    <th>Umpan Balik</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $a)
                    <tr>
                        <td>@include('partials.foto', ['foto' => $a->foto])</td>
                        <td>{{ $a->nama_siswa }}</td>
                        <td><b>{{ $a->judul }}</b><br><small style="color:var(--muted)">{{ $a->lokasi }}</small></td>
                        <td>
                            <select class="inp" name="status" form="f{{ $a->id }}" style="width:125px">
                                @foreach (\App\Models\Aspirasi::STATUS as $s)
                                    <option value="{{ $s }}" @selected($a->status === $s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input class="inp" name="umpan_balik" form="f{{ $a->id }}" value="{{ $a->umpan_balik }}" placeholder="Tulis umpan balik"></td>
                        <td>
                            <form id="f{{ $a->id }}" method="POST" action="{{ route('admin.update', $a) }}">@csrf @method('PUT')</form>
                            <button class="btn-sm" form="f{{ $a->id }}">Simpan</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $data->links('partials.paginasi') }}
    @else
        <p style="color:var(--muted)">Belum ada aspirasi.</p>
    @endif
</div>
@endsection