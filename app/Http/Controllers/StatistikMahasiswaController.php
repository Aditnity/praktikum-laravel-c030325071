<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa; // <--- INI YANG KURANG (WAJIB DITAMBAHKAN)

class StatistikMahasiswaController extends Controller
{
    public function __invoke(Request $request)
    {
        $total = Mahasiswa::count();
        $perProdi = Mahasiswa::selectRaw('prodi, count(*) as jumlah')
            ->groupBy('prodi')
            ->get();

        return view('statistik', compact('total', 'perProdi'));
    }
}