<?php

/**
 * P13 - Model Laboratorium (Tugas Inventaris Lab Komputer)
 * Nama    : Dimas Satrio Wicaksono
 * Proyek  : belajar-laravel (Pemrograman Web Lanjut)
 */

namespace App\Models;

class Laboratorium
{
    private static $daftar_lab = [
        ['kode_lab' => 'LAB01', 'nama_lab' => 'Lab Pemrograman Dasar', 'penanggung_jawab' => 'Septa, S.Kom., M.Kom.', 'kapasitas_pc' => 40, 'status' => 'Tersedia', 'fasilitas' => 'AC, Proyektor, Visual Studio Code, PHP & MySQL'],
        ['kode_lab' => 'LAB02', 'nama_lab' => 'Lab Jaringan Komputer', 'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.', 'kapasitas_pc' => 30, 'status' => 'Tersedia', 'fasilitas' => 'AC, Router Cisco, Switch, Cisco Packet Tracer'],
        ['kode_lab' => 'LAB03', 'nama_lab' => 'Lab Multimedia & Game', 'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.', 'kapasitas_pc' => 25, 'status' => 'Sedang Maintenance', 'fasilitas' => 'PC Spek Tinggi, Unity, Blender, VR Headset'],
        ['kode_lab' => 'LAB04', 'nama_lab' => 'Lab Basis Data', 'penanggung_jawab' => 'Andi Pratama, S.T., M.Kom.', 'kapasitas_pc' => 35, 'status' => 'Tersedia', 'fasilitas' => 'AC, MySQL Server, DBeaver, Proyektor'],
        ['kode_lab' => 'LAB05', 'nama_lab' => 'Lab Kecerdasan Buatan', 'penanggung_jawab' => 'Siti Aminah, S.Kom., M.T.', 'kapasitas_pc' => 20, 'status' => 'Sedang Maintenance', 'fasilitas' => 'GPU Workstation, Python, Jupyter, TensorFlow'],
    ];

    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$daftar_lab as $lab) {
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}
