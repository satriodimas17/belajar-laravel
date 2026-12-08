# LEMBAR KERJA MAHASISWA — PERTEMUAN 19
## Audit Keamanan & Pengujian Mitigasi (XSS dan SQL Injection)

Nama   : Dimas Satrio Wicaksono
Proyek : belajar-laravel (Pemrograman Web Lanjut)

---

## 1. Status Pengerjaan

| Bagian                                                        | Status |
|----------------------------------------------------------------|--------|
| 19.4 Latihan — Lab Keamanan Web (`/lab-keamanan`)               | ✅ Selesai |
| 19.5 Tugas — Audit Anti-XSS pada seluruh View Blade             | ✅ Selesai |
| 19.5 Tugas — Audit Anti-SQL Injection pada Controller/Model     | ✅ Selesai |
| 19.5 Tugas — Verifikasi @csrf, $fillable, session http_only     | ✅ Selesai |
| 19.5 Tugas — Commit Git & push ke GitHub                        | ⏳ Dilakukan manual oleh mahasiswa (lihat `perintah-git-p19.txt`) |

Catatan penting: Bagian Tugas (audit) **tidak menambah halaman baru** di
website, karena sifatnya adalah perbaikan kode pada fitur yang *sudah ada*
dari pertemuan sebelumnya (Laporan Kas, Laporan Buku, Denda, Nilai Akademik,
Login Portal & Perpus). Itu sebabnya setelah dijalankan, yang terlihat di
beranda hanya tautan "Lab Keamanan Web (Latihan)" — bukan berarti Tugas belum
dikerjakan. Bukti pengerjaan Tugas ada di bagian 3 (kode) dan 4 (hasil tes)
lembar kerja ini.

---

## 2. Ringkasan Perubahan per File

### a. Latihan (file baru)
- `app/Models/Anggota.php`, `app/Models/Komentar.php` — model + `$fillable`.
- `database/migrations/..._create_anggotas_table.php`,
  `..._create_komentars_table.php`.
- `app/Http/Controllers/KeamananController.php` — pencarian anti-SQLi
  (Eloquent binding) + whitelist kolom `orderBy` + papan komentar anti-XSS.
- `resources/views/keamanan_lab.blade.php` — seluruh output `{{ }}`, form
  komentar pakai `@csrf`.
- `routes/web.php` — grup `Route::prefix('lab-keamanan')`.

### b. Tugas (audit pada file proyek mandiri yang sudah ada)
| File | Celah yang Ditemukan | Perbaikan |
|---|---|---|
| `app/Http/Controllers/LaporanController.php` | Parameter `?kategori=` di URL dicetak balik ke halaman tanpa whitelist (celah Reflected XSS) dan masuk ke nama file unduhan CSV (celah Header/Response Splitting). | Ditambahkan `ambilKategori()` dengan whitelist `in_array($kategori, ['Semua','Pemasukan','Pengeluaran'], true)`; nilai asing otomatis jatuh ke `'Semua'`. |
| `app/Http/Controllers/PerpusLaporanController.php` | Sudah ada whitelist status, namun kolom `judul_buku`/`penulis` yang disimpan pengguna dicetak mentah ke file CSV sehingga rentan **CSV/Formula Injection** (rumus Excel seperti `=HYPERLINK(...)` bisa otomatis dieksekusi saat file dibuka di Excel). | Ditambahkan `amanCsv()` yang membubuhkan tanda kutip `'` di depan nilai yang diawali `= + - @`. |
| `app/Http/Controllers/NilaiAkademikController.php` | Mode `?debug=1` memakai `dd()` yang membocorkan struktur data mentah meski di server production (**Information Disclosure**). | Dibungkus `!app()->isProduction()` sehingga `dd()` hanya aktif di lingkungan lokal. |
| `app/Http/Controllers/PerpusDendaController.php` | Celah debug yang sama persis seperti di atas. | Perbaikan yang sama: `!app()->isProduction()`. |
| Seluruh `resources/views/*.blade.php` | Diperiksa satu per satu — **tidak ditemukan** satupun pemakaian `{!! !!}` untuk data dari pengguna. | Tidak perlu perubahan; sudah konsisten memakai `{{ }}`. |
| Seluruh Model Eloquent (`User`, `Buku`, `Mahasiswa`, `Anggota`, `Komentar`) | Diperiksa — seluruhnya sudah mendefinisikan `protected $fillable`. | Tidak perlu perubahan. (`Laboratorium.php` dan `MataKuliah.php` bukan model Eloquent/database — keduanya kelas data statis biasa dari P13, sehingga `$fillable` memang tidak relevan untuk keduanya). |
| `config/session.php` | Diperiksa — `'http_only' => true` dan `'same_site' => 'lax'` sudah aktif secara bawaan Laravel. | Tidak perlu perubahan. |
| Form login (`auth_login.blade.php`, `perpus_login.blade.php`) & seluruh form POST lain | Diperiksa — seluruhnya sudah menyertakan `@csrf`. | Tidak perlu perubahan. |

---

## 3. Bukti Pengujian Payload (Uji Dinamis)

Payload yang dicobakan dan hasilnya (lihat detail otomatis di
`tests/Feature/AuditKeamananTest.php` dan `tests/Feature/KeamananLabTest.php`):

| # | Payload | Target Fitur | Hasil |
|---|---|---|---|
| 1 | `<script>alert('XSS')</script>` | Komentar Lab Keamanan (`/lab-keamanan`) | Tampil sebagai teks `&lt;script&gt;...`, tidak tereksekusi |
| 2 | `<img src=x onerror=alert('XSS')>` | Komentar Lab Keamanan | Tampil sebagai teks aman, tidak tereksekusi |
| 3 | `<script>alert("XSS-1")</script>` | Filter `?kategori=` Laporan Kas | Dipaksa kembali ke whitelist `Semua`, payload tidak pernah dicetak balik |
| 4 | `<img src=x onerror=alert(1)>` | Filter `?status=` Laporan Buku | Dipaksa kembali ke whitelist `Semua` |
| 5 | `<script>alert("XSS-STORED")</script>` (disimpan sbg judul buku) | Laporan Buku (Stored XSS) | Tampil ter-escape `&lt;script&gt;...` |
| 6 | `' OR '1'='1` | Pencarian Anggota (`/lab-keamanan?q=`) | 0 baris data, tidak membocorkan tabel |
| 7 | `' UNION SELECT 1,2,3 --` | Pencarian Anggota | Query gagal menembus, data aman |
| 8 | `?sort=id;DROP` | Pengurutan Anggota | Kolom asing ditolak whitelist, otomatis kembali ke `kode_anggota` |
| 9 | `' OR '1'='1` pada `status` Laporan Buku | Filter Laporan Buku | Tidak menembus, tetap whitelist `Semua` |
| 10 | `' UNION SELECT 1,2,3 --` pada `status` Laporan Buku | Filter Laporan Buku | Tidak menembus |
| 11 | `email = "' OR '1'='1' -- "` | Form Login Portal (`/login`) | Login ditolak (validasi email gagal), tetap tamu |
| 12 | `password = "' OR '1'='1"` | Form Login Portal | Login ditolak |
| 13 | `email = "admin' --@kampus.ac.id"` | Form Login Perpustakaan (`/perpus/login`) | Login ditolak, tetap tamu |
| 14 | `=HYPERLINK("http://jahat.test","klik")` (CSV Injection) | Export Excel Laporan Buku | Dibubuhi tanda kutip pengaman `'=HYPERLINK...`, tidak jadi rumus aktif |
| 15 | `?debug=1` di server `APP_ENV=production` | Kalkulator Denda | Data mentah tidak lagi ditampilkan |

---

## 4. Hasil Jalan Otomatis (Bukti Objektif)

Perintah yang dijalankan:
```
php artisan migrate
php artisan test
```

Hasil akhir (seluruh tes lulus — **49 passed, 145 assertions**), mencakup:
- `Tests\Feature\KeamananLabTest`  (8 tes — Latihan 19.4)
- `Tests\Feature\AuditKeamananTest` (15 tes — Tugas 19.5, audit statis + uji payload)
- Seluruh test suite proyek lain (`BukuApiTest`, `MahasiswaApiTest`,
  `NilaiAkademikTest`, `ProyekMandiriTest`, dll.) tetap lulus — artinya
  perbaikan keamanan **tidak merusak** fitur yang sudah berjalan sebelumnya.

---

## 5. Kesimpulan

Proyek `belajar-laravel` telah diaudit terhadap dua kerentanan utama OWASP
Top 10 (Injection): **Cross-Site Scripting (XSS)** dan **SQL Injection**,
ditambah verifikasi pertahanan pendukung (CSRF, Mass Assignment, Session
Cookie HttpOnly). Dua celah tambahan ditemukan dan diperbaiki di luar
contoh pada modul (CSV/Formula Injection pada ekspor Excel, dan Information
Disclosure lewat mode debug di production). Seluruh perbaikan dibuktikan
lulus oleh test otomatis sehingga aman untuk di-commit dan diunggah ke
GitHub mengikuti `p19-bahan/perintah-git-p19.txt`.
