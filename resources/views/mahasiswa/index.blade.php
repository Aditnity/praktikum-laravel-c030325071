@extends('layouts.app')

@section('judul', 'Daftar Mahasiswa - SIAKAD')

@section('konten')
    <h1>Daftar Seluruh Mahasiswa</h1>
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr style="background-color: #ddd;">
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Status Akademik</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswa as $mhs)
            <tr style="background-color: {{ $loop->even ? '#f9f9f9' : '#ffffff' }}">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->prodi }}</td>
                <td>
                    @if ($mhs->semester >= 7)
                        <span style="color: red; font-weight: bold;">Tingkat Akhir</span>
                    @else
                        <span style="color: green;">Mahasiswa Aktif</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('mahasiswa.show', $mhs->id) }}">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" align="center">Tidak ada data mahasiswa.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection
