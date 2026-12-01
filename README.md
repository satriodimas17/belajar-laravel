# Belajar Laravel — Pemrograman Web Lanjut

Kumpulan latihan dan tugas mandiri mata kuliah **Pemrograman Web Lanjut** (Pertemuan 13–18)
menggunakan **Laravel 13** dan **MySQL**. Cakupan: MVC, autentikasi & role, RESTful API,
error handling & testing, laporan (PDF/Excel), serta version control dengan Git & GitHub.

## Identitas Pembuat

| Keterangan | Isi |
|---|---|
| Nama | Dimas Satrio Wicaksono |
| NIM | [ISI NIM KAMU] |
| Mata Kuliah | Pemrograman Web Lanjut |

## Fitur per Pertemuan

| Pertemuan | Materi | URL |
|---|---|---|
| 13 | MVC: Katalog Mata Kuliah & Direktori Laboratorium | `/matakuliah`, `/laboratorium` |
| 14 | Autentikasi & Role: Portal Akademik & E-Perpustakaan | `/login`, `/perpus/login` |
| 15 | RESTful API & konsumen API | `/api/mahasiswa`, `/api/buku`, `/perpus/katalog-api` |
| 16 | Error handling, debugging & testing: Kalkulator IP, Modul Denda | `/uji-nilai`, `/perpus/denda` |
| 17 | Laporan: filter, cetak langsung, export PDF & Excel (CSV) | `/laporan`, `/perpus/laporan` |
| 18 | Version control: Git & GitHub | repositori ini |

## Cara Menjalankan Proyek

1. Pastikan terpasang **PHP 8.3+**, **Composer**, dan **MySQL** (disarankan Laragon).
2. Clone repositori lalu masuk ke foldernya:
   ```bash
   git clone <url-repositori-ini>
   cd belajar-laravel
   ```
3. Pasang dependensi:
   ```bash
   composer install
   ```
4. Salin berkas environment lalu buat APP_KEY:
   ```bash
   copy .env.example .env      # Windows (Linux/macOS: cp .env.example .env)
   php artisan key:generate
   ```
5. Buat database kosong `belajar_laravel` di MySQL, sesuaikan `DB_*` di `.env`, lalu:
   ```bash
   php artisan migrate:fresh --seed
   ```
6. Jalankan server dan buka <http://127.0.0.1:8000>:
   ```bash
   php artisan serve
   ```

Akun contoh (hasil seeder, password `rahasia123`): `dimas.admin@kampus.ac.id`,
`dimas.mhs@kampus.ac.id`, `dimas.pustakawan@kampus.ac.id`, `dimas.anggota@kampus.ac.id`.

## Menjalankan Pengujian

```bash
php artisan test
```

## Catatan Keamanan

Berkas `.env` dan folder `vendor/` **tidak** diunggah ke repositori (diabaikan oleh `.gitignore`).
