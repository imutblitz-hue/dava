<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // aspirasi milik siswa yang sedang login
    private function milik(Request $r)
    {
        return Aspirasi::where('user_id', $r->user()->id);
    }

    public function dashboard(Request $r)
    {
        return view('siswa.dashboard', [
            'stat' => Aspirasi::ringkas($this->milik($r)),
            'aspirasi' => $this->milik($r)->latest('id')->take(5)->get(),
            'umpanBalik' => $this->milik($r)->whereNotNull('umpan_balik')->latest('updated_at')->take(5)->get(),
        ]);
    }

    public function buat()
    {
        return view('siswa.buat', ['kategoris' => Kategori::orderBy('nama')->get()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'lokasi' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.required' => 'Foto wajib dilampirkan.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // simpan file ke storage/app/public/aspirasi, yang disimpan di database hanya path-nya
        $data['foto'] = $r->file('foto')->store('aspirasi', 'public');

        Aspirasi::create($data + [
            'user_id' => $r->user()->id,
            'nama_siswa' => $r->user()->name,
        ]);

        return redirect()->route('siswa.status')->with('success', 'Aspirasi berhasil dikirim');
    }

    public function status(Request $r)
    {
        return view('siswa.status', [
            'data' => $this->milik($r)->with('kategori')->latest('id')->paginate(5),
        ]);
    }

    public function histori(Request $r)
    {
        return view('siswa.histori', [
            'data' => $this->milik($r)->latest('id')->paginate(5),
        ]);
    }
}