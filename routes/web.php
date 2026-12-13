<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\QueryBuilderDemoController;
use App\Http\Controllers\InteraksiDatabaseController;
use App\Http\Controllers\EloquentDemoController;
use App\Http\Controllers\MahasiswaEloquentController;

Route::get('/demo-query', [QueryBuilderDemoController::class, 'tampilkanSemua']);
Route::get('/demo-filter', [QueryBuilderDemoController::class, 'tampilkanFilter']);

// Halaman utama langsung diarahkan ke daftar mahasiswa
Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

// Jalur otomatis untuk modul praktikum kita
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('matakuliah', MatakuliahController::class);

Route::get('/sapa-controller', [SapaController::class, 'index']);

// Route untuk menampilkan halaman form (GET)
Route::get('/mahasiswa-uji', function () {
    return view('mahasiswa.form-uji');
});

// Route untuk memproses kiriman data dari form (POST)
Route::post('/mahasiswa-uji', [MahasiswaController::class, 'store']);

// Route untuk menguji response JSON (Langkah Kerja 5)
Route::get('/mahasiswa-api', [MahasiswaController::class, 'apiIndex']);

Route::get('/praktikum4', [InteraksiDatabaseController::class, 'index']);

Route::get('/praktikum6', [EloquentDemoController::class, 'index']);


Route::get('/praktikum7', [MahasiswaEloquentController::class, 'index']);
Route::post('/praktikum7/store', [MahasiswaEloquentController::class, 'store']);
Route::delete('/praktikum7/delete/{id}', [MahasiswaEloquentController::class, 'destroy']);