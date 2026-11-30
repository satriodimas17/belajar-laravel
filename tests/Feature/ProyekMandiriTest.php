<?php

/**
 * P16 - Automated Testing Tugas Modul Denda E-Perpustakaan
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Automated Testing - Tugas P16 (Modul Denda E-Perpustakaan)
 * Jalankan dengan: php artisan test
 */
class ProyekMandiriTest extends TestCase
{
    // 1. Skenario Normal (Positive Test)
    public function test_halaman_utama_denda_dapat_diakses_dan_menampilkan_data(): void
    {
        $response = $this->get('/perpus/denda');

        $response->assertStatus(200);
        $response->assertSee('Modul Denda Perpustakaan');
        $response->assertSee('Rizky Pratama');
    }

    public function test_perhitungan_denda_terlambat_akurat(): void
    {
        // PJM-001 telat 4 hari x Rp 1.000 = Rp 4.000
        $response = $this->get('/perpus/denda/hitung/PJM-001');

        $response->assertStatus(200);
        $response->assertSee('4 hari');
        $response->assertSee('Rp 4.000');
    }

    public function test_pengembalian_tepat_waktu_tidak_kena_denda(): void
    {
        // PJM-002 dikembalikan sebelum jatuh tempo -> denda Rp 0
        $response = $this->get('/perpus/denda/hitung/PJM-002');

        $response->assertStatus(200);
        $response->assertSee('0 hari');
        $response->assertSee('Rp 0');
    }

    // 2. Skenario Penanganan Error (Exception Test)
    public function test_data_tidak_wajar_tidak_crash_dan_menampilkan_pesan_try_catch(): void
    {
        // PJM-003 tanggal kembali lebih awal dari tanggal pinjam
        $response = $this->get('/perpus/denda/hitung/PJM-003');

        $response->assertStatus(200);
        $response->assertSee('tidak boleh lebih awal');
    }

    // 3. Skenario Data Tidak Ditemukan (Negative Test)
    public function test_kode_peminjaman_palsu_mengembalikan_404(): void
    {
        $response = $this->get('/perpus/denda/hitung/XXX-999');

        $response->assertStatus(404);
    }
}
