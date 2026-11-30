{{-- Dibuat oleh: Dimas Satrio Wicaksono | P17 Tugas: Template PDF Laporan Buku --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku E-Perpustakaan</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .kop-surat h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-info { width: 100%; margin-bottom: 15px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 8px; text-align: left; }
        .data-table th { background-color: #2c3e50; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 40px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 65px; }
    </style>
</head>
<body>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h2>Perpustakaan Kampus (E-Perpustakaan)</h2>
        <h4>Laporan Inventaris &amp; Ketersediaan Koleksi Buku</h4>
        <p>Jl. Pendidikan Raya No. 10, Gedung Perpustakaan Pusat | Email: perpus@kampus.ac.id</p>
    </div>

    <!-- INFORMASI LAPORAN -->
    <table class="meta-info">
        <tr>
            <td style="width: 20%;"><b>Filter Status</b></td>
            <td style="width: 30%;">: {{ $status_aktif }}</td>
            <td style="width: 20%;"><b>Tanggal Cetak</b></td>
            <td style="width: 30%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Jumlah Data</b></td>
            <td>: {{ $rekap['total_judul'] }} Judul</td>
            <td><b>Dicetak Oleh</b></td>
            <td>: Dimas Satrio Wicaksono</td>
        </tr>
    </table>

    <!-- TABEL DATA UTAMA -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 13%;">Kode</th>
                <th style="width: 35%;">Judul Buku</th>
                <th style="width: 24%;">Penulis</th>
                <th style="width: 9%;">Stok</th>
                <th style="width: 13%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($buku as $b)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $b->kode_buku }}</td>
                <td>{{ $b->judul_buku }}</td>
                <td>{{ $b->penulis }}</td>
                <td class="text-center">{{ $b->stok }}</td>
                <td class="text-center">{{ $b->stok > 0 ? 'Tersedia' : 'Habis' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">Tidak ada data.</td></tr>
            @endforelse

            <tr class="total-row">
                <td colspan="4" class="text-right">Total Judul Buku</td>
                <td colspan="2" class="text-center">{{ $rekap['total_judul'] }} judul</td>
            </tr>
            <tr class="total-row">
                <td colspan="4" class="text-right">Total Stok Eksemplar</td>
                <td colspan="2" class="text-center">{{ $rekap['total_stok'] }} buah</td>
            </tr>
            <tr class="total-row" style="background-color: #d9edf7;">
                <td colspan="4" class="text-right">Judul dengan Stok Habis</td>
                <td colspan="2" class="text-center">{{ $rekap['judul_habis'] }} judul</td>
            </tr>
        </tbody>
    </table>

    <!-- TANDA TANGAN PENGESAHAN -->
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Kepala Perpustakaan</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Pustakawan</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
        </tr>
    </table>

</body>
</html>
