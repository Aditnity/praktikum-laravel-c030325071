<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktikum 7 - CRUD Eloquent</title>
</head>
<body>
    <h1>Manajemen Mahasiswa (Eloquent ORM)</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <!-- Form Tambah Data -->
    <h3>Tambah Mahasiswa Baru</h3>
    <form action="{{ url('/praktikum7/store') }}" method="POST">
        @csrf
        <input type="text" name="nim" placeholder="NIM" required><br><br>
        <input type="text" name="nama" placeholder="Nama Lengkap" required><br><br>
        <input type="text" name="prodi" placeholder="Program Studi" required><br><br>
        <input type="number" name="semester" placeholder="Semester" required><br><br>
        <button type="submit">Simpan Data</button>
    </form>

    <hr>

    <!-- Tabel Daftar Data -->
    <h3>Daftar Mahasiswa</h3>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Semester</th>
            <th>Aksi</th>
        </tr>
        @forelse ($mahasiswas as $mhs)
            <tr>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->prodi }}</td>
                <td>{{ $mhs->semester }}</td>
                <td>
                    <!-- Form Hapus Data -->
                    <form action="{{ url('/praktikum7/delete/' . $mhs->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada data mahasiswa.</td>
            </tr>
        @endforelse
    </table>
</body>
</html>