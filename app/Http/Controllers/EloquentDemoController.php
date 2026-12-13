<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa; // Wajib mengimpor Model Mahasiswa

class EloquentDemoController extends Controller
{
    public function index()
    {
        // 1. Mengambil semua data menggunakan Eloquent
        $mahasiswa = Mahasiswa::all();

        // 2. Mengambil data dengan kondisi (Contoh: Semester > 2)
        // $mahasiswa = Mahasiswa::where('semester', '>', 2)->get();

        return view('praktikum6.index', compact('mahasiswa'));
    }
}