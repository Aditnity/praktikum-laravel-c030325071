<!DOCTYPE html>
<html lang="id">
<head>
    <title>Demo Query Builder</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <ul>
        @forelse ($data as $mhs)
            <li>{{ $mhs->nama }} - Prodi: {{ $mhs->prodi }} (Semester {{ $mhs->semester }})</li>
        @empty
            <li>Data kosong.</li>
        @endforelse
    </ul>
</body>
</html>