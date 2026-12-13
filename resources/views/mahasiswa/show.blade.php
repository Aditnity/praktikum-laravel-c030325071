@extends('layouts.app')

@section('judul', 'Detail ' . $mahasiswa->nama)

@section('konten')
    <h1>Detail Informasi Mahasiswa</h1>
    <div style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; background: #fafafa;">
        <p><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
        <p><strong>Nama Lengkap:</strong> {{ $mahasiswa->nama }}</p>
        <p><strong>Program Studi:</strong> {{ $mahasiswa->prodi }}</p>
        <p><strong>Semester berjalan:</strong> Semester {{ $mahasiswa->semester }}</p>
    </div>
    <br>
    <a href="{{ route('mahasiswa.index') }}">&laquo; Kembali ke Halaman Utama</a>
@endsection
