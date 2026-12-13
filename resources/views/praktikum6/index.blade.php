<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktikum 6 - Eloquent ORM</title>
</head>
<body>
    <h1>Daftar Mahasiswa Menggunakan Eloquent ORM</h1>
    <ul>
        @forelse ($mahasiswa as $mhs)
            <li>
                <strong>{{ $mhs->nama }}</strong> - 
                NIM: {{ $mhs->nim }} | 
                Prodi: {{ $mhs->prodi }} | 
                Semester: {{ $mhs->semester }}
            </li>
        @empty
            <li>Data mahasiswa kosong.</li>
        @endforelse
    </ul>
</body>
</html>
