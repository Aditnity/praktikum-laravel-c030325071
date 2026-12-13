<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa; // Wajib mengimpor Model Mahasiswa

class MahasiswaEloquentController extends Controller
{
    // 1. Menampilkan semua data
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('praktikum7.index', compact('mahasiswas'));
    }

    // 2. Menyimpan data baru (Create)
    public function store(Request $request)
    {
        $mahasiswa = new Mahasiswa();
        $mahasiswa->nim = $request->nim;
        $mahasiswa->nama = $request->nama;
        $mahasiswa->prodi = $request->prodi;
        $mahasiswa->semester = $request->semester;
        $mahasiswa->save(); // Menyimpan ke database via Eloquent

        return redirect('/praktikum7')->with('success', 'Data berhasil ditambahkan!');
    }

    // 3. Mengubah data (Update berdasarkan ID)
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        $mahasiswa->nama = $request->nama;
        $mahasiswa->prodi = $request->prodi;
        $mahasiswa->save(); // Menyimpan perubahan

        return redirect('/praktikum7')->with('success', 'Data berhasil diubah!');
    }

    // 4. Menghapus data (Delete)
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        $mahasiswa->delete(); // Menghapus data via Eloquent

        return redirect('/praktikum7')->with('success', 'Data berhasil dihapus!');
    }
}