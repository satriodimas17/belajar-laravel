<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $nama_klinik }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        nav { background: #2c3e50; padding: 12px; border-radius: 5px; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        .card { background: white; padding: 20px; margin-top: 20px; border-radius: 8px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ url('/klinik') }}">Beranda</a>
        <a href="{{ url('/klinik/layanan') }}">Layanan</a>
        <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a>
    </nav>

    <div class="card">
        <h1>Selamat Datang di {{ $nama_klinik }}</h1>
        <p><b>Jam Operasional:</b> {{ $jam_operasional }}</p>
        <p><b>Kepala Klinik:</b> {{ $kepala_klinik }}</p>
    </div>
</body>
</html>