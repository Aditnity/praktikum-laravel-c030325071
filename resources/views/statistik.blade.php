<!DOCTYPE html>
<html lang="id">
<head>
    <title>Statistik Mahasiswa</title>
</head>
<body>
    <h1>Statistik Mahasiswa</h1>
    <p>Total Mahasiswa: {{ $total }}</p>
    
    <h2>Jumlah per Program Studi:</h2>
    <ul>
        @foreach($perProdi as $p)
            <li>{{ $p->prodi }}: {{ $p->jumlah }} mahasiswa</li>
        @endforeach
    </ul>
</body>
</html>