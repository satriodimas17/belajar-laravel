<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Layanan Klinik</title>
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
        <h2>Daftar Poli Tersedia</h2>
        <ul>
            <li><a href="{{ url('/klinik/poli/Umum') }}">Poli Umum</a></li>
            <li><a href="{{ url('/klinik/poli/Gigi') }}">Poli Gigi</a></li>
            <li><a href="{{ url('/klinik/poli/Konseling-Mahasiswa') }}">Poli Konseling Mahasiswa</a></li>
        </ul>
    </div>
</body>
</html>