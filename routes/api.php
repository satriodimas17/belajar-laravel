<?php

/**
 * P15 - Endpoint RESTful API (/api/mahasiswa & /api/buku)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaApiController;
use App\Http\Controllers\Api\BukuApiController;

// Latihan P15 -> http://127.0.0.1:8000/api/mahasiswa
Route::apiResource('mahasiswa', MahasiswaApiController::class);

// Tugas P15  -> http://127.0.0.1:8000/api/buku
Route::apiResource('buku', BukuApiController::class);
