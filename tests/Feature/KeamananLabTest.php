<?php

/**
 * P19 - Latihan: Pengujian otomatis Lab Keamanan Web (XSS & SQL Injection)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 *
 * Memakai DatabaseTransactions: data uji otomatis dibatalkan (rollback).
 * Pastikan sudah menjalankan: php artisan migrate
 */

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Komentar;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class KeamananLabTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_lab_keamanan_dapat_dibuka(): void
    {
        $this->get('/lab-keamanan')->assertOk()->assertSee('Laboratorium Pengujian Keamanan Web');
    }

    public function test_payload_sqli_or_1_equals_1_tidak_membocorkan_data(): void
    {
        $this->get('/lab-keamanan')->assertOk(); // memastikan data awal terisi

        $respons = $this->get('/lab-keamanan?q=' . urlencode("' OR '1'='1"));

        $respons->assertOk()
                ->assertSee('Data tidak ditemukan')
                ->assertDontSee('rizky@kampus.ac.id')
                ->assertDontSee('budi@kampus.ac.id');
    }

    public function test_payload_sqli_union_select_ditangkal(): void
    {
        $respons = $this->get('/lab-keamanan?q=' . urlencode("' UNION SELECT 1,2,3 -- "));

        $respons->assertOk()->assertSee('Data tidak ditemukan');
    }

    public function test_sort_berbahaya_jatuh_ke_whitelist_dan_tabel_tetap_ada(): void
    {
        $this->get('/lab-keamanan?sort=id;DROP')->assertOk();
        $this->get('/lab-keamanan?sort=' . urlencode('nama;DROP TABLE anggotas'))->assertOk();

        $this->assertTrue(Schema::hasTable('anggotas'));
    }

    public function test_komentar_xss_script_tampil_sebagai_teks_aman(): void
    {
        $payload = "<script>alert('UJI-XSS-1')</script>";

        $this->post('/lab-keamanan/komentar', ['pengirim' => 'Penguji', 'isi_komentar' => $payload])
             ->assertRedirect('/lab-keamanan');

        $this->assertDatabaseHas('komentars', ['isi_komentar' => $payload]); // tersimpan apa adanya

        $this->get('/lab-keamanan')
             ->assertOk()
             ->assertDontSee($payload, false)                       // TIDAK ada tag script mentah
             ->assertSee('&lt;script&gt;alert(&#039;UJI-XSS-1&#039;)', false); // tampil sebagai entitas HTML
    }

    public function test_komentar_xss_img_onerror_tampil_sebagai_teks_aman(): void
    {
        $payload = '<img src=x onerror=alert("UJI-XSS-2")>';

        $this->post('/lab-keamanan/komentar', ['pengirim' => 'Penguji', 'isi_komentar' => $payload]);

        $this->get('/lab-keamanan')
             ->assertOk()
             ->assertDontSee($payload, false)
             ->assertSee('&lt;img src=x onerror=alert(&quot;UJI-XSS-2&quot;)&gt;', false);
    }

    public function test_validasi_server_menolak_input_kosong_dan_terlalu_panjang(): void
    {
        $this->post('/lab-keamanan/komentar', ['pengirim' => '', 'isi_komentar' => ''])
             ->assertSessionHasErrors(['pengirim', 'isi_komentar']);

        $this->post('/lab-keamanan/komentar', ['pengirim' => str_repeat('a', 61), 'isi_komentar' => 'ok'])
             ->assertSessionHasErrors('pengirim');

        $this->post('/lab-keamanan/komentar', ['pengirim' => 'ok', 'isi_komentar' => str_repeat('b', 301)])
             ->assertSessionHasErrors('isi_komentar');
    }

    public function test_mass_assignment_kolom_di_luar_fillable_diabaikan(): void
    {
        $komentar = new Komentar(['pengirim' => 'x', 'isi_komentar' => 'y', 'id' => 9999]);
        $anggota  = new Anggota(['kode_anggota' => 'T-1', 'nama' => 'n', 'email' => 'e', 'status' => 'Aktif', 'id' => 9999]);

        $this->assertNull($komentar->id);
        $this->assertNull($anggota->id);
    }
}
