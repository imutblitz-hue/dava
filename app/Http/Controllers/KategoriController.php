<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return view('admin.kategori', [
            'kategoris' => Kategori::withCount('aspirasis')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate(['nama' => ['required', 'string', 'max:100', 'unique:kategoris,nama']]);
        Kategori::create(['nama' => trim($data['nama'])]);

        return back()->with('success', 'Kategori ditambahkan');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return back()->with('success', 'Kategori dihapus');
    }
}