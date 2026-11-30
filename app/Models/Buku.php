<?php

/**
 * P15 - Model Buku (tabel bukus)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    // Nama tabel dibuat eksplisit supaya pasti "bukus" sesuai soal
    protected $table = 'bukus';

    protected $fillable = [
        'kode_buku',
        'judul_buku',
        'penulis',
        'stok',
    ];
}
