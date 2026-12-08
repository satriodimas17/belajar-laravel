<?php

/**
 * P16 - Modul Denda E-Perpustakaan (Tugas Proyek Mandiri)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * TUGAS P16 - Modul Denda Peminjaman E-Perpustakaan Kampus
 * (melanjutkan tema E-Perpustakaan dari Pertemuan 15)
 *
 * Fitur utama yang diuji : perhitungan denda keterlambatan pengembalian buku.
 * Tarif denda            : Rp 1.000 per hari keterlambatan.
 */
class PerpusDendaController extends Controller
{
    private const TARIF_DENDA_PER_HARI = 1000;

    // Data simulasi peminjaman (tanggal tetap supaya hasil tes selalu konsisten)
    private $data_peminjaman = [
        'PJM-001' => [
            'peminjam'    => 'Rizky Pratama',
            'judul_buku'  => 'Pemrograman Web dengan Laravel',
            'tgl_pinjam'  => '2026-11-01',
            'jatuh_tempo' => '2026-11-08',
            'tgl_kembali' => '2026-11-12',   // telat 4 hari
        ],
        'PJM-002' => [
            'peminjam'    => 'Siti Nabila',
            'judul_buku'  => 'Basis Data Dasar',
            'tgl_pinjam'  => '2026-11-03',
            'jatuh_tempo' => '2026-11-10',
            'tgl_kembali' => '2026-11-09',   // tepat waktu
        ],
        'PJM-003' => [
            'peminjam'    => 'Budi Hartono',
            'judul_buku'  => 'Algoritma dan Struktur Data',
            'tgl_pinjam'  => '2026-11-10',
            'jatuh_tempo' => '2026-11-17',
            'tgl_kembali' => '2026-11-05',   // DATA TIDAK WAJAR (kembali sebelum pinjam)
        ],
    ];

    public function index()
    {
        return view('perpus_denda_index', [
            'peminjaman' => $this->data_peminjaman,
        ]);
    }

    public function hitung(Request $request, $kode)
    {
        // ERROR HANDLING #1: kode peminjaman palsu -> 404 + log
        if (!isset($this->data_peminjaman[$kode])) {
            Log::warning("Akses kode peminjaman tidak terdaftar: " . $kode);
            abort(404, "Data peminjaman dengan kode {$kode} tidak ditemukan di sistem perpustakaan.");
        }

        $p = $this->data_peminjaman[$kode];

        // DEBUGGING: buka URL dengan ?debug=1 untuk melihat data mentah
        // P19: mode debug dimatikan di production (mencegah Information Disclosure)
        if (!app()->isProduction() && $request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Memeriksa data mentah sebelum denda dihitung',
                'kode'       => $kode,
                'data'       => $p,
            ]);
        }

        // ERROR HANDLING #2: try-catch + throw Exception + Log::error
        try {
            $pinjam  = strtotime($p['tgl_pinjam']);
            $tempo   = strtotime($p['jatuh_tempo']);
            $kembali = strtotime($p['tgl_kembali']);

            if ($pinjam === false || $tempo === false || $kembali === false) {
                throw new \Exception("Format tanggal pada data peminjaman tidak valid.");
            }

            if ($kembali < $pinjam) {
                throw new \Exception("Tanggal pengembalian tidak boleh lebih awal dari tanggal peminjaman.");
            }

            // BUG LOGIKA #1 (sudah diperbaiki): dulu selisih dihitung dari tgl_pinjam,
            // sehingga buku yang dikembalikan tepat waktu tetap kena denda.
            // Sekarang selisih dihitung dari jatuh_tempo, dan nilai negatif dijadikan 0.
            $hari_telat = max(0, (int) floor(($kembali - $tempo) / 86400));

            $denda = $hari_telat * self::TARIF_DENDA_PER_HARI;

            Log::info("Denda dihitung untuk {$kode}", ['hari_telat' => $hari_telat, 'denda' => $denda]);

            return view('perpus_denda_hasil', [
                'kode'        => $kode,
                'p'           => $p,
                'hari_telat'  => $hari_telat,
                'denda'       => number_format($denda, 0, ',', '.'),
                'pesan_error' => null,
            ]);

        } catch (\Throwable $e) {

            Log::error("Gagal menghitung denda {$kode}: " . $e->getMessage(), [
                'file'  => $e->getFile(),
                'baris' => $e->getLine(),
            ]);

            return view('perpus_denda_hasil', [
                'kode'        => $kode,
                'p'           => $p,
                'hari_telat'  => 0,
                'denda'       => '0',
                'pesan_error' => $e->getMessage(),
            ]);
        }
    }
}
