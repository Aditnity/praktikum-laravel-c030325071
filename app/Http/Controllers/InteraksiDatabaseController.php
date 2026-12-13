<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Mahasiswa; // Wajib diimpor untuk pendekatan Eloquent

class InteraksiDatabaseController extends Controller
{
    public function index()
    {
        // 1. Pendekatan Raw SQL (SQL Murni)
        $dataRaw = DB::select("SELECT * FROM mahasiswas");

        // 2. Pendekatan Query Builder
        $dataQueryBuilder = DB::table('mahasiswas')->get();

        // 3. Pendekatan Eloquent ORM
        $dataEloquent = Mahasiswa::all();

        // Kirim ketiga hasil pendekatan ke view
        return view('praktikum4.index', compact('dataRaw', 'dataQueryBuilder', 'dataEloquent'));
    }
}