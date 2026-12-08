<?php

namespace Database\Seeders;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class SiswaAspirasiSeeder extends Seeder
{
    public function run(): void
    {
        $kat = fn ($nama) => Kategori::firstOrCreate(['nama' => $nama])->id;

        // [lokasi, kategori, judul, status, umpan balik]
        $contoh = [
            ['Ruang Kelas XII RPL 1', 'Elektronik', 'Proyektor tidak menyala', 'selesai', 'Sudah diperbaiki teknisi pada 12 Jan 2026'],
            ['Toilet Lantai 2', 'Kebersihan', 'Kran air bocor', 'proses', 'Sedang dijadwalkan petugas kebersihan'],
            ['Ruang Kelas XII RPL 1', 'Furniture', 'Kursi patah', 'menunggu', null],
            ['Ruang Kelas XII RPL 1', 'Elektronik', 'Kipas kelas mati', 'selesai', 'Kipas sudah diganti'],
        ];

        foreach (User::where('role', 'siswa')->get() as $siswa) {
            foreach ($contoh as [$lokasi, $k, $judul, $status, $fb]) {
                Aspirasi::create([
                    'user_id' => $siswa->id,
                    'nama_siswa' => $siswa->name,
                    'lokasi' => $lokasi,
                    'kategori_id' => $kat($k),
                    'judul' => $judul,
                    'status' => $status,
                    'umpan_balik' => $fb,
                ]);
            }
        }
    }
}