<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matakuliah;

class MatakuliahController extends Controller
{
    public function index()
    {
        return 'index: daftar seluruh mata kuliah';
    }

    public function create()
    {
        return 'create: form tambah mata kuliah';
    }

    public function store(Request $request)
    {
        return 'store: simpan data mata kuliah baru';
    }

    public function show(Matakuliah $matakuliah)
    {
        return "show: detail mata kuliah";
    }
}
