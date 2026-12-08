<?php

/**
 * P19 - Model Komentar (Lab Keamanan Web)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    // Anti Mass Assignment: hanya kolom ini yang boleh diisi massal
    protected $fillable = ['pengirim', 'isi_komentar'];
}
