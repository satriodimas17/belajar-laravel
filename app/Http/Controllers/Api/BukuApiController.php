<?php

/**
 * P15 - RESTful API Katalog Buku (Tugas)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuApiController extends Controller
{
    /**
     * Aturan validasi. Saat update, kode_buku boleh sama dengan miliknya sendiri.
     */
    private function aturan(?string $id = null): array
    {
        return [
            'kode_buku'  => 'required|string|max:20|unique:bukus,kode_buku' . ($id ? ',' . $id : ''),
            'judul_buku' => 'required|string|max:200',
            'penulis'    => 'required|string|max:100',
            'stok'       => 'required|integer|min:0',
        ];
    }

    private function pesanValidasi(): array
    {
        return [
            'kode_buku.required'  => 'Kode buku wajib diisi.',
            'kode_buku.unique'    => 'Kode buku sudah terdaftar, gunakan kode lain.',
            'judul_buku.required' => 'Judul buku wajib diisi.',
            'penulis.required'    => 'Penulis wajib diisi.',
            'stok.required'       => 'Stok wajib diisi.',
            'stok.integer'        => 'Stok harus berupa bilangan bulat.',
            'stok.min'            => 'Stok minimal 0.',
        ];
    }

    // 1. GET /api/buku -> seluruh koleksi buku (200 OK)
    public function index()
    {
        $bukus = Buku::orderBy('id', 'asc')->get();

        return response()->json([
            'status'      => true,
            'pesan'       => 'Daftar katalog buku berhasil diambil',
            'jumlah_data' => $bukus->count(),
            'data'        => $bukus
        ], 200);
    }

    // 2. POST /api/buku -> tambah buku baru (201 Created / 422 Unprocessable)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->aturan(), $this->pesanValidasi());

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Validasi gagal! Periksa kembali data buku yang dikirim.',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku = Buku::create($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

        return response()->json([
            'status' => true,
            'pesan'  => 'Buku baru berhasil ditambahkan ke katalog',
            'data'   => $buku
        ], 201);
    }

    // 3. GET /api/buku/{id} -> detail 1 buku (200 OK / 404 Not Found)
    public function show(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Buku dengan ID ' . $id . ' tidak ditemukan!'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan'  => 'Detail buku ditemukan',
            'data'   => $buku
        ], 200);
    }

    // 4. PUT /api/buku/{id} -> perbarui buku (200 OK / 404 / 422)
    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Buku dengan ID ' . $id . ' tidak ditemukan, tidak bisa diperbarui!'
            ], 404);
        }

        $validator = Validator::make($request->all(), $this->aturan($id), $this->pesanValidasi());

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Validasi gagal saat memperbarui data buku!',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku->update($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

        return response()->json([
            'status' => true,
            'pesan'  => 'Data buku berhasil diperbarui',
            'data'   => $buku
        ], 200);
    }

    // 5. DELETE /api/buku/{id} -> hapus buku (200 OK / 404)
    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Buku dengan ID ' . $id . ' tidak ditemukan, tidak ada yang dihapus!'
            ], 404);
        }

        $judul = $buku->judul_buku;
        $buku->delete();

        return response()->json([
            'status' => true,
            'pesan'  => 'Buku "' . $judul . '" berhasil dihapus dari katalog'
        ], 200);
    }
}
