<?php

/**
 * P19 - Tugas: Audit Keamanan Proyek Mandiri (XSS, SQL Injection, CSRF, Mass Assignment)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 *
 * Bagian 1: audit statis (memindai kode sumber seluruh proyek).
 * Bagian 2: uji dinamis (mengirim payload serangan ke fitur proyek).
 * Memakai DatabaseTransactions: data uji otomatis dibatalkan (rollback).
 */

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuditKeamananTest extends TestCase
{
    use DatabaseTransactions;

    // ---------- helper pemindai file ----------
    private function semuaFile(string $folder, string $pola): array
    {
        $hasil = [];
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(base_path($folder), \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (preg_match($pola, $file->getFilename())) {
                $hasil[] = $file->getPathname();
            }
        }
        return $hasil;
    }

    // =====================================================================
    // BAGIAN 1 - AUDIT STATIS
    // =====================================================================

    public function test_tidak_ada_view_yang_memakai_blade_unescaped(): void
    {
        $temuan = [];
        foreach ($this->semuaFile('resources/views', '/\.blade\.php$/') as $f) {
            if (str_contains(file_get_contents($f), '{!!')) {
                $temuan[] = basename($f);
            }
        }
        $this->assertSame([], $temuan, 'View memakai {!! !!}: ' . implode(', ', $temuan));
    }

    public function test_tidak_ada_query_raw_berbahaya_di_kode_aplikasi(): void
    {
        $pola = '/(DB::unprepared|whereRaw|orderByRaw|selectRaw|havingRaw|groupByRaw|DB::select\(\s*"|mysqli_query|\$_(GET|POST|REQUEST))/';
        $temuan = [];
        foreach (array_merge($this->semuaFile('app', '/\.php$/'), $this->semuaFile('routes', '/\.php$/')) as $f) {
            if (preg_match($pola, file_get_contents($f))) {
                $temuan[] = basename($f);
            }
        }
        $this->assertSame([], $temuan, 'Query raw ditemukan: ' . implode(', ', $temuan));
    }

    public function test_setiap_form_post_memiliki_csrf(): void
    {
        $temuan = [];
        foreach ($this->semuaFile('resources/views', '/\.blade\.php$/') as $f) {
            $isi = file_get_contents($f);
            if (preg_match('/<form[^>]*method="?(POST|PUT|PATCH|DELETE)/i', $isi) && !str_contains($isi, '@csrf')) {
                $temuan[] = basename($f);
            }
        }
        $this->assertSame([], $temuan, 'Form tanpa @csrf: ' . implode(', ', $temuan));
    }

    public function test_setiap_model_mendefinisikan_fillable(): void
    {
        $tanpaFillable = [];
        foreach ($this->semuaFile('app/Models', '/\.php$/') as $f) {
            $kelas = 'App\\Models\\' . basename($f, '.php');
            // Class biasa (bukan Eloquent, mis. data statis P13) tidak punya $fillable
            if (!is_subclass_of($kelas, \Illuminate\Database\Eloquent\Model::class)) {
                continue;
            }
            if (count((new $kelas)->getFillable()) === 0) {
                $tanpaFillable[] = $kelas;
            }
        }
        $this->assertSame([], $tanpaFillable, 'Model tanpa $fillable: ' . implode(', ', $tanpaFillable));
    }

    public function test_cookie_sesi_httponly_dan_samesite_aktif(): void
    {
        $this->assertTrue(config('session.http_only'));
        $this->assertContains(config('session.same_site'), ['lax', 'strict']);
    }

    // =====================================================================
    // BAGIAN 2 - UJI DINAMIS: XSS
    // =====================================================================

    public function test_xss_reflected_pada_filter_laporan_kas_dinetralkan(): void
    {
        $payload = '<script>alert("XSS-1")</script>';

        $this->get('/laporan?kategori=' . urlencode($payload))
             ->assertOk()
             ->assertDontSee($payload, false)
             ->assertSee('Kategori: Semua'); // nilai asing dipaksa kembali ke whitelist
    }

    public function test_xss_img_onerror_pada_filter_laporan_buku_dinetralkan(): void
    {
        $payload = '<img src=x onerror=alert(1)>';

        $this->get('/perpus/laporan?status=' . urlencode($payload))
             ->assertOk()
             ->assertDontSee($payload, false)
             ->assertSee('Status: Semua');
    }

    public function test_xss_stored_judul_buku_tampil_sebagai_teks_di_laporan(): void
    {
        $payload = '<script>alert("XSS-STORED")</script>';
        Buku::create(['kode_buku' => 'XSS-01', 'judul_buku' => $payload, 'penulis' => 'Penyerang', 'stok' => 1]);

        $this->get('/perpus/laporan')
             ->assertOk()
             ->assertDontSee($payload, false)
             ->assertSee('&lt;script&gt;alert(&quot;XSS-STORED&quot;)', false);
    }

    // =====================================================================
    // BAGIAN 2 - UJI DINAMIS: SQL INJECTION
    // =====================================================================

    public function test_sqli_or_1_equals_1_pada_filter_laporan_buku_tidak_menembus(): void
    {
        $respons = $this->get('/perpus/laporan?status=' . urlencode("' OR '1'='1"));

        $respons->assertOk()->assertSee('Status: Semua'); // payload tidak pernah sampai ke query
    }

    public function test_sqli_union_select_pada_filter_laporan_buku_tidak_menembus(): void
    {
        $respons = $this->get('/perpus/laporan?status=' . urlencode("Habis' UNION SELECT 1,2,3 -- "));

        $respons->assertOk()->assertSee('Status: Semua');
    }

    public function test_sqli_pada_form_login_portal_ditolak(): void
    {
        $this->post('/login', ['email' => "' OR '1'='1' -- ", 'password' => 'asal'])
             ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'dimas.mhs@kampus.ac.id', 'password' => "' OR '1'='1"])
             ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_sqli_pada_form_login_perpus_ditolak(): void
    {
        $this->post('/perpus/login', ['email' => "admin' --@kampus.ac.id", 'password' => "' OR '1'='1"]);
        $this->assertGuest();
    }

    // =====================================================================
    // BAGIAN 2 - TEMUAN AUDIT YANG SUDAH DIPERBAIKI
    // =====================================================================

    public function test_header_download_csv_tidak_bisa_disusupi_lewat_parameter(): void
    {
        $respons = $this->get('/laporan/excel?kategori=' . urlencode('x"; filename="evil.exe'));

        $header = $respons->headers->get('Content-Disposition');
        $this->assertStringContainsString('Laporan-Kas-Semua-', $header);
        $this->assertStringNotContainsString('evil', $header);
    }

    public function test_csv_injection_rumus_excel_dinetralkan(): void
    {
        Buku::create([
            'kode_buku'  => 'CSV-01',
            'judul_buku' => '=HYPERLINK("http://jahat.test","klik")',
            'penulis'    => '@SUM(1+1)',
            'stok'       => 1,
        ]);

        $isi = $this->get('/perpus/laporan/excel')->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $isi);   // diberi awalan petik
        $this->assertStringContainsString("'@SUM", $isi);
        $this->assertStringNotContainsString(';=HYPERLINK', $isi); // tidak ada rumus "telanjang"
        $this->assertStringNotContainsString(';"=HYPERLINK', $isi);
    }

    public function test_mode_debug_dimatikan_di_production(): void
    {
        $this->app['env'] = 'production';

        $this->get('/perpus/denda/hitung/PJM-001?debug=1')
             ->assertOk()
             ->assertDontSee('INFO_DEBUG'); // tidak ada dump data mentah
    }
}
