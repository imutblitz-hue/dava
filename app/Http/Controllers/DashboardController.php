<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalSiswa = User::where('role', 'siswa')->count();
        $siswaTerbaru = User::where('role', 'siswa')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalSiswa', 'siswaTerbaru'));
    }

    public function siswa()
    {
        return view('siswa.dashboard');
    }
}