{{-- Dibuat oleh: Dimas Satrio Wicaksono --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modul Denda Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #16a085; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        th, td { padding: 11px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .btn { padding: 6px 12px; background: #16a085; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 5px; }
        .btn-debug { background: #8e44ad; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Modul Denda Perpustakaan &amp; Quality Assurance</h2>
        <p>Pilih data peminjaman untuk menguji skenario normal, error handling, dan debugging:</p>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Jatuh Tempo</th>
                    <th>Dikembalikan</th>
                    <th>Aksi Uji Coba</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($peminjaman as $kode => $item)
                <tr>
                    <td><b>{{ $kode }}</b></td>
                    <td>{{ $item['peminjam'] }}</td>
                    <td>{{ $item['judul_buku'] }}</td>
                    <td>{{ $item['jatuh_tempo'] }}</td>
                    <td>{{ $item['tgl_kembali'] }}</td>
                    <td>
                        <a href="{{ url('/perpus/denda/hitung/' . $kode) }}" class="btn">Hitung Denda</a>
                        <a href="{{ url('/perpus/denda/hitung/' . $kode . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin-top: 20px; font-size: 14px;">
            <b>Uji Error 404:</b> <a href="{{ url('/perpus/denda/hitung/XXX-999') }}">Klik untuk menguji kode peminjaman palsu (XXX-999)</a>
        </p>
    </div>
    <div style="text-align:center;margin-top:25px;font-size:12px;color:#888;">Dibuat oleh <b>Dimas Satrio Wicaksono</b></div>
</body>
</html>
