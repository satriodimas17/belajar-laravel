<?php

/**
 * P19 - Model Anggota (Lab Keamanan Web)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    // Anti Mass Assignment: hanya kolom ini yang boleh diisi massal
    protected $fillable = ['kode_anggota', 'nama', 'email', 'status'];
}
