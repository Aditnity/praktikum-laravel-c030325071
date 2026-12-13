<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Sistem Informasi Akademik')</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0;">

    <header style="padding: 20px; background: #f4f4f4;">
        <h2>Sistem Informasi Akademik Kampus</h2>
        {{-- Menyisipkan komponen partial navbar --}}
        @include('partials.navbar')
    </header>

    <main style="padding: 20px; min-height: 400px;">
        @yield('konten')
    </main>

    <footer style="background: #333; color: white; text-align: center; padding: 10px; position: relative; bottom: 0; width: 100%;">
        <p>&copy; {{ date('Y') }} | Praktikum Pemrograman Web Framework Laravel 13</p>
    </footer>

</body>
</html>
