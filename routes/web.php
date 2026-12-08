<?php

/**
 * Routing P13 (MVC), P14 (Autentikasi + Role), P15 (Client API), P16 (Testing), P17 (Laporan) & P19 (Keamanan)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\PerpusDendaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PerpusLaporanController;
use App\Http\Controllers\KeamananController;

Route::get('/', function () {
    return view('welcome');
});

/* ===== PERTEMUAN 13 : Latihan Katalog Mata Kuliah ===== */
Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

/* ===== PERTEMUAN 13 : Tugas Laboratorium ===== */
Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

/* ===== PERTEMUAN 14 : Latihan Portal Akademik ===== */
Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

/* ===== PERTEMUAN 14 : Tugas E-Perpustakaan ===== */
Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login'])->name('perpus.login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::get('/dashboard', [PerpusAuthController::class, 'dashboard'])->middleware('auth');
    Route::post('/logout', [PerpusAuthController::class, 'logout'])->middleware('auth');

    Route::get('/kelola-buku', function () {
        return "<h1>Kelola Buku</h1><p>Halaman khusus Pustakawan.</p><a href='/perpus/dashboard'>Kembali</a>";
    })->middleware(['auth', 'role:pustakawan']);

    Route::get('/pinjam-buku', function () {
        return "<h1>Pinjam Buku</h1><p>Halaman khusus Anggota.</p><a href='/perpus/dashboard'>Kembali</a>";
    })->middleware(['auth', 'role:anggota']);
});

/* ===== PERTEMUAN 15 : Latihan Portal Konsumen API Mahasiswa ===== */
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

/* ===== PERTEMUAN 15 : Tugas Katalog Buku (Konsumen API) ===== */
Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

/* ===== PERTEMUAN 16 : Latihan Kalkulator IP (Error Handling & Debugging) ===== */
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

/* ===== PERTEMUAN 16 : Tugas Modul Denda E-Perpustakaan ===== */
Route::prefix('perpus/denda')->group(function () {
    Route::get('/', [PerpusDendaController::class, 'index']);
    Route::get('/hitung/{kode}', [PerpusDendaController::class, 'hitung']);
});

/* ===== PERTEMUAN 17 : Latihan Laporan Kas Himpunan (Filter, Print, PDF, Excel) ===== */
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

/* ===== PERTEMUAN 17 : Tugas Laporan Data Buku E-Perpustakaan ===== */
Route::prefix('perpus/laporan')->group(function () {
    Route::get('/', [PerpusLaporanController::class, 'index']);
    Route::get('/pdf', [PerpusLaporanController::class, 'exportPdf']);
    Route::get('/excel', [PerpusLaporanController::class, 'exportExcel']);
});

/* ===== PERTEMUAN 19 : Latihan Laboratorium Uji Keamanan Web (XSS & SQL Injection) ===== */
Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});
