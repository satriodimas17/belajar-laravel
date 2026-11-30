<?php

/**
 * Seeder data contoh untuk P14 (akun), P15 (mahasiswas & bukus)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 *
 * Jalankan : php artisan migrate:fresh --seed
 */

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- P14: akun contoh (password semua: rahasia123) ----------
        $akun = [
            ['name' => 'Dimas Satrio Wicaksono', 'email' => 'dimas.admin@kampus.ac.id',      'role' => 'admin'],
            ['name' => 'Dimas Satrio Wicaksono', 'email' => 'dimas.mhs@kampus.ac.id',        'role' => 'mahasiswa'],
            ['name' => 'Dimas Satrio Wicaksono', 'email' => 'dimas.pustakawan@kampus.ac.id', 'role' => 'pustakawan'],
            ['name' => 'Dimas Satrio Wicaksono', 'email' => 'dimas.anggota@kampus.ac.id',    'role' => 'anggota'],
        ];

        foreach ($akun as $a) {
            User::updateOrCreate(
                ['email' => $a['email']],
                [
                    'name'     => $a['name'],
                    'password' => Hash::make('rahasia123'),
                    'role'     => $a['role'],
                ]
            );
        }

        // ---------- P15 Latihan: tabel mahasiswas ----------
        // CATATAN: NIM Dimas di bawah ini hanya contoh, ganti dengan NIM aslimu.
        $mahasiswas = [
            ['nim' => '2210114001', 'nama' => 'Budi Santoso',           'jurusan' => 'Teknik Informatika', 'ipk' => 3.85],
            ['nim' => '2410114001', 'nama' => 'Rizky Pratama',          'jurusan' => 'Teknik Informatika', 'ipk' => 3.80],
            ['nim' => '2410114002', 'nama' => 'Siti Nabila',            'jurusan' => 'Teknik Informatika', 'ipk' => 3.92],
            ['nim' => '2410114010', 'nama' => 'Dimas Satrio Wicaksono', 'jurusan' => 'Teknik Informatika', 'ipk' => 3.75],
        ];

        foreach ($mahasiswas as $m) {
            Mahasiswa::updateOrCreate(['nim' => $m['nim']], $m);
        }

        // ---------- P15 Tugas: tabel bukus ----------
        $bukus = [
            ['kode_buku' => 'BK-001', 'judul_buku' => 'Pemrograman Web dengan Laravel', 'penulis' => 'Septa, S.Kom., M.Kom.', 'stok' => 10],
            ['kode_buku' => 'BK-002', 'judul_buku' => 'Basis Data Dasar',               'penulis' => 'Andi Pratama',           'stok' => 5],
            ['kode_buku' => 'BK-003', 'judul_buku' => 'Algoritma dan Struktur Data',    'penulis' => 'Rina Wijaya',            'stok' => 0],
            ['kode_buku' => 'BK-004', 'judul_buku' => 'Jaringan Komputer',              'penulis' => 'Dr. Budi Santoso',       'stok' => 7],
            ['kode_buku' => 'BK-005', 'judul_buku' => 'Kecerdasan Buatan',              'penulis' => 'Siti Aminah',            'stok' => 3],
        ];

        foreach ($bukus as $b) {
            Buku::updateOrCreate(['kode_buku' => $b['kode_buku']], $b);
        }
    }
}
