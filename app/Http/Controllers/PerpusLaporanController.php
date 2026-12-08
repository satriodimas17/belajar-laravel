<?php

/**
 * P17 - Tugas Mandiri: Laporan Data Buku E-Perpustakaan (Filter, Print, PDF, Excel)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PerpusLaporanController extends Controller
{
    // Pilihan filter yang diizinkan (whitelist supaya input URL tidak sembarangan)
    private const FILTER_VALID = ['Semua', 'Tersedia', 'Habis'];

    // Ambil data buku dari database sesuai filter status ketersediaan stok
    private function ambilDataBuku(string $status)
    {
        $query = Buku::orderBy('kode_buku');

        if ($status === 'Tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($status === 'Habis') {
            $query->where('stok', '<=', 0);
        }

        return $query->get();
    }

    // Normalisasi parameter ?status=... dari URL
    private function ambilStatus(Request $request): string
    {
        $status = $request->query('status', 'Semua');

        return in_array($status, self::FILTER_VALID, true) ? $status : 'Semua';
    }

    // P19 (Audit Keamanan): cegah CSV/Formula Injection. Sel teks yang diawali
    // = + - @ akan dianggap rumus oleh Excel, jadi diberi awalan tanda petik.
    private function amanCsv($nilai): string
    {
        $teks = (string) $nilai;

        return preg_match('/^[=+\-@\t\r]/', $teks) ? "'" . $teks : $teks;
    }

    // Rekapitulasi ringkasan untuk baris total
    private function hitungRekap($buku): array
    {
        return [
            'total_judul' => $buku->count(),
            'total_stok'  => (int) $buku->sum('stok'),
            'judul_habis' => $buku->where('stok', '<=', 0)->count(),
        ];
    }

    // 1. Halaman laporan di web (/perpus/laporan)
    public function index(Request $request)
    {
        $status = $this->ambilStatus($request);
        $buku   = $this->ambilDataBuku($status);

        return view('perpus_laporan_index', [
            'buku'         => $buku,
            'status_aktif' => $status,
            'rekap'        => $this->hitungRekap($buku),
        ]);
    }

    // 2. Export PDF (/perpus/laporan/pdf?status=...&mode=stream|download)
    public function exportPdf(Request $request)
    {
        $status = $this->ambilStatus($request);
        $mode   = $request->query('mode', 'download');
        $buku   = $this->ambilDataBuku($status);

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'buku'          => $buku,
            'status_aktif'  => $status,
            'rekap'         => $this->hitungRekap($buku),
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Buku-' . $status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel/CSV UTF-8 BOM (/perpus/laporan/excel?status=...)
    public function exportExcel(Request $request)
    {
        $status = $this->ambilStatus($request);
        $buku   = $this->ambilDataBuku($status);
        $rekap  = $this->hitungRekap($buku);

        $nama_file = 'Laporan-Buku-' . $status . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($buku, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel membaca karakter dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            // Header kolom (pemisah ';' untuk Excel region Indonesia)
            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok', 'Status'], ';');

            $no = 1;
            foreach ($buku as $row) {
                fputcsv($handle, [
                    $no++,
                    $this->amanCsv($row->kode_buku),
                    $this->amanCsv($row->judul_buku),
                    $this->amanCsv($row->penulis),
                    $row->stok,
                    $row->stok > 0 ? 'Tersedia' : 'Habis',
                ], ';');
            }

            // Baris kosong + rekapitulasi
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL JUDUL BUKU', $rekap['total_judul'], ''], ';');
            fputcsv($handle, ['', '', '', 'TOTAL STOK', $rekap['total_stok'], ''], ';');
            fputcsv($handle, ['', '', '', 'JUDUL STOK HABIS', $rekap['judul_habis'], ''], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}
