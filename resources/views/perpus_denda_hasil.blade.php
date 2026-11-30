{{-- Dibuat oleh: Dimas Satrio Wicaksono --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Perhitungan Denda - {{ $kode }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 560px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 15px; border-radius: 5px; margin-top: 15px; }
        .btn { display: inline-block; margin-top: 20px; padding: 8px 16px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Rincian Denda Peminjaman {{ $kode }}</h2>

        @if ($pesan_error)
            <div class="alert-error">
                <b>Peringatan Sistem (Tertangkap Blok Try-Catch):</b><br>
                {{ $pesan_error }}
            </div>
        @endif

        <p><b>Peminjam:</b> {{ $p['peminjam'] }}</p>
        <p><b>Judul Buku:</b> {{ $p['judul_buku'] }}</p>
        <p><b>Tanggal Pinjam:</b> {{ $p['tgl_pinjam'] }}</p>
        <p><b>Jatuh Tempo:</b> {{ $p['jatuh_tempo'] }}</p>
        <p><b>Tanggal Dikembalikan:</b> {{ $p['tgl_kembali'] }}</p>

        @if (!$pesan_error)
            <div class="alert-sukses">
                Keterlambatan: <b>{{ $hari_telat }} hari</b><br>
                Total Denda: <b>Rp {{ $denda }}</b>
            </div>
        @endif

        <a href="{{ url('/perpus/denda') }}" class="btn">&laquo; Kembali ke Daftar Peminjaman</a>
    </div>
    <div style="text-align:center;margin-top:25px;font-size:12px;color:#888;">Dibuat oleh <b>Dimas Satrio Wicaksono</b></div>
</body>
</html>
