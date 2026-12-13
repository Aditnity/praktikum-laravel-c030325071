<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktikum 4 - Perbandingan Interaksi Database</title>
</head>
<body>
    <h1>Perbandingan 3 Pendekatan Interaksi Database</h1>

    <h3>1. Menggunakan Raw SQL (DB::select)</h3>
    <ul>
        @foreach ($dataRaw as $mhs)
            <li>{{ $mhs->nama }} - {{ $mhs->prodi }}</li>
        @endforeach
    </ul>

    <h3>2. Menggunakan Query Builder (DB::table)</h3>
    <ul>
        @foreach ($dataQueryBuilder as $mhs)
            <li>{{ $mhs->nama }} - {{ $mhs->prodi }}</li>
        @endforeach
    </ul>

    <h3>3. Menggunakan Eloquent ORM (Model::all)</h3>
    <ul>
        @foreach ($dataEloquent as $mhs)
            <li>{{ $mhs->nama }} - {{ $mhs->prodi }}</li>
        @endforeach
    </ul>
</body>
</html>