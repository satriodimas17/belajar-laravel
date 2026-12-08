{{-- Dibuat oleh: Dimas Satrio Wicaksono --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Belajar Laravel | Dimas Satrio Wicaksono</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 25px 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.08); }
        h1 { margin-top: 0; color: #2c3e50; border-bottom: 3px solid #ff2d20; padding-bottom: 10px; }
        h3 { color: #2c3e50; margin-bottom: 8px; }
        ul { margin-top: 0; line-height: 1.9; }
        a { color: #2980b9; text-decoration: none; }
        a:hover { color: #1a5276; text-decoration: underline; }
        li { transition: transform .15s; }
        li:hover { transform: translateX(4px); }
        @media (max-width: 600px) {
            body { padding: 12px; }
            .container { padding: 16px; }
            h1 { font-size: 22px; }
        }
        .nama { background: #eef6ff; border-left: 4px solid #3498db; padding: 10px 14px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Belajar Laravel (MySQL)</h1>
    <div class="nama">Pemrograman Web Lanjut &mdash; <b>Dimas Satrio Wicaksono</b></div>

    <h3>Pertemuan 13 - MVC</h3>
    <ul>
        <li><a href="{{ url('/matakuliah') }}">Katalog Mata Kuliah</a> (Latihan)</li>
        <li><a href="{{ url('/laboratorium') }}">Direktori Laboratorium</a> (Tugas)</li>
    </ul>

    <h3>Pertemuan 14 - Autentikasi &amp; Role</h3>
    <ul>
        <li><a href="{{ url('/login') }}">Login Portal Akademik</a> | <a href="{{ url('/register') }}">Registrasi</a> (Latihan)</li>
        <li><a href="{{ url('/perpus/login') }}">Login E-Perpustakaan</a> | <a href="{{ url('/perpus/register') }}">Registrasi</a> (Tugas)</li>
    </ul>

    <h3>Pertemuan 15 - RESTful API</h3>
    <ul>
        <li><a href="{{ url('/client-mahasiswa') }}">Portal Konsumen API Mahasiswa</a> (Latihan)</li>
        <li><a href="{{ url('/api/mahasiswa') }}">GET /api/mahasiswa</a> (JSON)</li>
        <li><a href="{{ url('/perpus/katalog-api') }}">Katalog Buku (Konsumen API)</a> (Tugas)</li>
        <li><a href="{{ url('/api/buku') }}">GET /api/buku</a> (JSON)</li>
    </ul>

    <h3>Pertemuan 16 - Error Handling, Debugging &amp; Testing</h3>
    <ul>
        <li><a href="{{ url('/uji-nilai') }}">Kalkulator IP (Simulasi Error &amp; Debug)</a> (Latihan)</li>
        <li><a href="{{ url('/perpus/denda') }}">Modul Denda E-Perpustakaan</a> (Tugas)</li>
    </ul>

    <h3>Pertemuan 17 - Laporan &amp; Export Data</h3>
    <ul>
        <li><a href="{{ url('/laporan') }}">Laporan Kas Himpunan (Filter, Print, PDF, Excel)</a> (Latihan)</li>
        <li><a href="{{ url('/perpus/laporan') }}">Laporan Data Buku E-Perpustakaan</a> (Tugas)</li>
    </ul>

    <h3>Pertemuan 19 - Keamanan Web (XSS &amp; SQL Injection)</h3>
    <ul>
        <li><a href="{{ url('/lab-keamanan') }}">Lab Keamanan Web (Anti-XSS &amp; Anti-SQLi)</a> (Latihan)</li>
    </ul>

    <div style="text-align:center;margin-top:25px;font-size:12px;color:#888;">Dibuat oleh <b>Dimas Satrio Wicaksono</b></div>
</div>
</body>
</html>