<?php

/**
 * P13 - Controller Laboratorium (Tugas)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

namespace App\Http\Controllers;

use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    private function hitungTotalPc($labs)
    {
        $total = 0;
        foreach ($labs as $lab) {
            $total += $lab['kapasitas_pc'];
        }
        return $total;
    }

    public function index()
    {
        $labs = Laboratorium::ambilSemuaLab();

        return view('lab_index', [
            'judul' => 'Direktori Laboratorium Komputer',
            'data_lab' => $labs,
            'total_pc' => $this->hitungTotalPc($labs),
            'filter_aktif' => 'semua',
        ]);
    }

    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data laboratorium tidak ditemukan.');
        }

        return view('lab_detail', ['lab' => $lab]);
    }

    public function statusLab($status = 'Tersedia')
    {
        // /laboratorium/status/tersedia  atau  /laboratorium/status/maintenance
        $status_lengkap = strtolower($status) === 'maintenance' ? 'Sedang Maintenance' : 'Tersedia';
        $labs = Laboratorium::filterBerdasarkanStatus($status_lengkap);

        return view('lab_index', [
            'judul' => 'Laboratorium: ' . $status_lengkap,
            'data_lab' => $labs,
            'total_pc' => $this->hitungTotalPc($labs),
            'filter_aktif' => strtolower($status) === 'maintenance' ? 'maintenance' : 'tersedia',
        ]);
    }
}
