<?php

/**
 * P15 - Pengujian otomatis RESTful API Katalog Buku (/api/buku)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 *
 * Memakai DatabaseTransactions: data uji otomatis dibatalkan (rollback)
 * sehingga data asli di database MySQL tidak ikut berubah.
 */

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BukuApiTest extends TestCase
{
    use DatabaseTransactions;

    private function dataBuku(array $timpa = []): array
    {
        return array_merge([
            'kode_buku'  => 'TST-001',
            'judul_buku' => 'Buku Uji Otomatis',
            'penulis'    => 'Dimas Satrio Wicaksono',
            'stok'       => 5,
        ], $timpa);
    }

    public function test_get_daftar_buku_mengembalikan_200_dan_format_json_standar(): void
    {
        $response = $this->getJson('/api/buku');

        $response->assertStatus(200)
                 ->assertJson(['status' => true])
                 ->assertJsonStructure(['status', 'pesan', 'jumlah_data', 'data']);
    }

    public function test_post_buku_valid_mengembalikan_201(): void
    {
        $response = $this->postJson('/api/buku', $this->dataBuku());

        $response->assertStatus(201)
                 ->assertJson(['status' => true])
                 ->assertJsonPath('data.kode_buku', 'TST-001');

        $this->assertDatabaseHas('bukus', ['kode_buku' => 'TST-001']);
    }

    public function test_post_buku_dengan_kode_kembar_ditolak_422(): void
    {
        Buku::create($this->dataBuku());

        $response = $this->postJson('/api/buku', $this->dataBuku());

        $response->assertStatus(422)
                 ->assertJson(['status' => false])
                 ->assertJsonValidationErrors(['kode_buku']);
    }

    public function test_post_buku_dengan_kolom_kosong_ditolak_422(): void
    {
        $response = $this->postJson('/api/buku', []);

        $response->assertStatus(422)
                 ->assertJson(['status' => false])
                 ->assertJsonValidationErrors(['kode_buku', 'judul_buku', 'penulis', 'stok']);
    }

    public function test_post_buku_dengan_stok_negatif_ditolak_422(): void
    {
        $response = $this->postJson('/api/buku', $this->dataBuku(['stok' => -1]));

        $response->assertStatus(422)->assertJsonValidationErrors(['stok']);
    }

    public function test_get_detail_buku_ditemukan_200(): void
    {
        $buku = Buku::create($this->dataBuku());

        $this->getJson('/api/buku/' . $buku->id)
             ->assertStatus(200)
             ->assertJsonPath('data.judul_buku', 'Buku Uji Otomatis');
    }

    public function test_get_detail_buku_tidak_ada_mengembalikan_404(): void
    {
        $this->getJson('/api/buku/99999999')
             ->assertStatus(404)
             ->assertJson(['status' => false]);
    }

    public function test_put_buku_memperbarui_data_200(): void
    {
        $buku = Buku::create($this->dataBuku());

        $this->putJson('/api/buku/' . $buku->id, $this->dataBuku(['judul_buku' => 'Judul Baru', 'stok' => 9]))
             ->assertStatus(200)
             ->assertJsonPath('data.judul_buku', 'Judul Baru');

        $this->assertDatabaseHas('bukus', ['id' => $buku->id, 'stok' => 9]);
    }

    public function test_put_buku_tidak_ada_mengembalikan_404(): void
    {
        $this->putJson('/api/buku/99999999', $this->dataBuku())->assertStatus(404);
    }

    public function test_delete_buku_menghapus_data_200_lalu_404(): void
    {
        $buku = Buku::create($this->dataBuku());

        $this->deleteJson('/api/buku/' . $buku->id)->assertStatus(200)->assertJson(['status' => true]);
        $this->assertDatabaseMissing('bukus', ['id' => $buku->id]);

        $this->deleteJson('/api/buku/' . $buku->id)->assertStatus(404);
    }
}
