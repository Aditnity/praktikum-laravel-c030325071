<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Contoh Resource Controller / Method standar
    public function index()
    {
        return view('mahasiswa.index');
    }

    // Contoh method dengan Request (menerima input)
    public function cari(Request $request)
    {
        $keyword = $request->input('keyword');
        return "Mencari mahasiswa dengan kata kunci: " . $keyword;
    }
}