<?php

/**
 * P15 - Pengujian otomatis RESTful API Mahasiswa (/api/mahasiswa)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

namespace Tests\Feature;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MahasiswaApiTest extends TestCase
{
    use DatabaseTransactions;

    private function dataMhs(array $timpa = []): array
    {
        return array_merge([
            'nim'     => '9999999901',
            'nama'    => 'Mahasiswa Uji',
            'jurusan' => 'Teknik Informatika',
            'ipk'     => 3.50,
        ], $timpa);
    }

    public function test_get_daftar_mahasiswa_200(): void
    {
        $this->getJson('/api/mahasiswa')
             ->assertStatus(200)
             ->assertJsonStructure(['status', 'pesan', 'jumlah_data', 'data']);
    }

    public function test_post_mahasiswa_valid_201(): void
    {
        $this->postJson('/api/mahasiswa', $this->dataMhs())
             ->assertStatus(201)
             ->assertJsonPath('data.nim', '9999999901');

        $this->assertDatabaseHas('mahasiswas', ['nim' => '9999999901']);
    }

    public function test_post_mahasiswa_nim_kembar_dan_ipk_di_luar_batas_ditolak_422(): void
    {
        Mahasiswa::create($this->dataMhs());

        $this->postJson('/api/mahasiswa', $this->dataMhs())
             ->assertStatus(422)->assertJsonValidationErrors(['nim']);

        $this->postJson('/api/mahasiswa', $this->dataMhs(['nim' => '9999999902', 'ipk' => 5]))
             ->assertStatus(422)->assertJsonValidationErrors(['ipk']);
    }

    public function test_get_put_delete_mahasiswa_tidak_ada_mengembalikan_404(): void
    {
        $this->getJson('/api/mahasiswa/99999999')->assertStatus(404);
        $this->putJson('/api/mahasiswa/99999999', $this->dataMhs())->assertStatus(404);
        $this->deleteJson('/api/mahasiswa/99999999')->assertStatus(404);
    }

    public function test_put_dan_delete_mahasiswa_berhasil(): void
    {
        $mhs = Mahasiswa::create($this->dataMhs());

        $this->putJson('/api/mahasiswa/' . $mhs->id, $this->dataMhs(['nama' => 'Nama Baru']))
             ->assertStatus(200)->assertJsonPath('data.nama', 'Nama Baru');

        $this->deleteJson('/api/mahasiswa/' . $mhs->id)->assertStatus(200);
        $this->assertDatabaseMissing('mahasiswas', ['id' => $mhs->id]);
    }
}
