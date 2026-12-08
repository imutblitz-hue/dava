<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $r)
    {
        $q = trim((string) $r->query('q'));

        $data = Aspirasi::with('kategori')
            ->when($q !== '', function ($query) use ($q) {
                $like = "%{$q}%";
                $query->where(function ($w) use ($like) {
                    $w->where('lokasi', 'like', $like)
                        ->orWhere('status', 'like', $like)
                        ->orWhere('nama_siswa', 'like', $like)
                        ->orWhere('judul', 'like', $like)
                        ->orWhereHas('kategori', fn ($k) => $k->where('nama', 'like', $like));
                });
            })
            ->latest('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.dashboard', [
            'stat' => Aspirasi::ringkas(),
            'data' => $data,
            'q' => $q,
        ]);
    }

    public function form()
    {
        return view('admin.form', ['kategoris' => Kategori::orderBy('nama')->get()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nama_siswa' => ['required', 'string', 'max:255'],
            'nis' => ['nullable', 'string', 'max:50'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Aspirasi::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Aspirasi berhasil ditambahkan');
    }

    public function status()
    {
        return view('admin.status', [
            'data' => Aspirasi::with('kategori')->latest('id')->paginate(5),
        ]);
    }

    public function update(Request $r, Aspirasi $aspirasi)
    {
        $data = $r->validate([
            'status' => ['required', 'in:' . implode(',', Aspirasi::STATUS)],
            'umpan_balik' => ['nullable', 'string'],
        ]);

        $aspirasi->update($data);

        return back()->with('success', 'Perubahan disimpan');
    }

    public function histori()
    {
        return view('admin.histori', [
            'data' => Aspirasi::latest('id')->paginate(5),
        ]);
    }
}