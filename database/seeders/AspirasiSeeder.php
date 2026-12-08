<?php

namespace Database\Seeders;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class AspirasiSeeder extends Seeder
{
    public function run(): void
    {
        $kat = [];
        foreach (['Elektronik', 'Furniture', 'Kebersihan', 'Bangunan', 'Lainnya'] as $nama) {
            $kat[$nama] = Kategori::firstOrCreate(['nama' => $nama])->id;
        }

        // [nama, nis, lokasi, kategori, judul, status, umpan balik]
        $data = [
            ['Andi Pratama', '2024001', 'Ruang Kelas XII RPL 1', 'Elektronik', 'Proyektor tidak menyala', 'selesai', 'Sudah diperbaiki teknisi pada 12 Jan 2026'],
            ['Budi Santoso', '2024002', 'Ruang Kelas XII RPL 1', 'Furniture', 'Meja goyang', 'proses', 'Menunggu tukang'],
            ['Citra Ayu', '2024003', 'Kantin Sekolah', 'Kebersihan', 'Tempat sampah penuh', 'menunggu', null],
            ['Dewi Lestari', '2024004', 'Perpustakaan', 'Elektronik', 'AC tidak dingin', 'menunggu', null],
            ['Eko Putra', '2024005', 'Lab Komputer', 'Elektronik', 'Mouse rusak', 'selesai', 'Sudah diganti'],
            ['Fani Rahma', '2024006', 'Lapangan', 'Bangunan', 'Ring basket miring', 'selesai', 'Sudah diperbaiki'],
            ['Gilang R.', '2024007', 'Musala', 'Kebersihan', 'Karpet kotor', 'selesai', 'Sudah dicuci'],
            ['Andi Pratama', '2024001', 'Toilet Lantai 2', 'Kebersihan', 'Kran air bocor', 'proses', 'Sedang dijadwalkan petugas kebersihan'],
            ['Andi Pratama', '2024001', 'Ruang Kelas XII RPL 1', 'Furniture', 'Kursi patah', 'menunggu', null],
            ['Andi Pratama', '2024001', 'Ruang Kelas XII RPL 1', 'Elektronik', 'Kipas kelas mati', 'selesai', 'Kipas sudah diganti'],
        ];

        foreach ($data as [$nama, $nis, $lokasi, $k, $judul, $status, $fb]) {
            Aspirasi::create([
                'nama_siswa' => $nama,
                'nis' => $nis,
                'lokasi' => $lokasi,
                'kategori_id' => $kat[$k],
                'judul' => $judul,
                'status' => $status,
                'umpan_balik' => $fb,
            ]);
        }
    }
}