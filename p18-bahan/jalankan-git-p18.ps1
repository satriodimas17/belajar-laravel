# =====================================================================
# jalankan-git-p18.ps1  -  Otomatisasi alur Git Pertemuan 18
# Nama   : Dimas Satrio Wicaksono
# Proyek : belajar-laravel (Pemrograman Web Lanjut)
#
# CARA PAKAI (jalankan dari folder proyek, mis. C:\laragon\www\belajar-laravel):
#   powershell -ExecutionPolicy Bypass -File .\p18-bahan\jalankan-git-p18.ps1 `
#       -Nama "Dimas Satrio Wicaksono" -Email "emailgithubmu@gmail.com" `
#       -RepoUrl "https://github.com/USERNAMEMU/belajar-laravel.git"
#
# Kalau -RepoUrl dikosongkan, skrip berhenti sebelum push (hanya sampai merge).
# =====================================================================
param(
    [string]$Nama    = "",
    [string]$Email   = "",
    [string]$RepoUrl = ""
)

function Git {
    & git @args
    if ($LASTEXITCODE -ne 0) { throw "Perintah git gagal: git $($args -join ' ')" }
}
function Judul($teks) { Write-Host "`n=== $teks ===" -ForegroundColor Cyan }

# --- 0. Pemeriksaan awal -------------------------------------------------
if (-not (Get-Command git -ErrorAction SilentlyContinue)) { throw "Git belum terpasang / belum ada di PATH." }
if (-not (Test-Path ".\artisan"))                          { throw "Jalankan skrip ini dari folder proyek Laravel (harus ada file 'artisan')." }
if (-not (Test-Path ".\p18-bahan\ui-perbaikan.patch"))     { throw "Folder p18-bahan\ belum ada di proyek." }

# --- 1. Konfigurasi identitas -------------------------------------------
Judul "1. Konfigurasi identitas & inisialisasi"
git --version
if ($Nama  -ne "") { Git config --global user.name  $Nama }
if ($Email -ne "") { Git config --global user.email $Email }
Git config --global init.defaultBranch main
$n = (git config --global user.name); $e = (git config --global user.email)
if (-not $n -or -not $e) { throw "Identitas belum diatur. Jalankan ulang dengan -Nama dan -Email." }
git config --list --global

# --- 2. git init + pengamanan .env/vendor -------------------------------
if (-not (Test-Path ".\.git")) { Git init }
Add-Content -Path ".git\info\exclude" -Value "p18-bahan/"      # folder bahan ini tidak ikut dilacak
$ign = Get-Content ".gitignore" -Raw
if ($ign -notmatch "(?m)^\.env\s*$" -or $ign -notmatch "(?m)^/vendor\s*$") { throw ".gitignore harus memuat .env dan /vendor!" }
Write-Host ".gitignore OK: .env dan /vendor diabaikan." -ForegroundColor Green
git status -s

# --- 3. Commit awal -----------------------------------------------------
Judul "2. Commit awal di branch main"
Git add .
Git commit -m "Inisialisasi proyek belajar-laravel (P13-P17)"
Git branch -M main

# --- 4. Cabang fitur 1: perbaikan UI ------------------------------------
Judul "3. Cabang fitur-perbaikan-ui"
Git checkout -b fitur-perbaikan-ui
Git apply --ignore-whitespace .\p18-bahan\ui-perbaikan.patch
git status -s
git diff --stat
Git add .
Git commit -m "Perbaikan UI beranda: hover link dan tampilan responsif"

# --- 5. Cabang fitur 2: dokumentasi README ------------------------------
Judul "4. Cabang fitur-readme-dokumentasi"
Git checkout main
Git checkout -b fitur-readme-dokumentasi
Copy-Item .\p18-bahan\README.md .\README.md -Force
git status -s
Git add README.md
Git commit -m "Menambahkan README dokumentasi proyek"

# --- 6. Merge ke main ---------------------------------------------------
Judul "5. Merge kedua cabang ke main"
Git checkout main
Git merge fitur-perbaikan-ui            # fast-forward
Git merge fitur-readme-dokumentasi --no-edit   # merge commit
Judul "Riwayat commit (SALIN / SCREENSHOT UNTUK LKM)"
git log --oneline --graph --decorate
Git branch -d fitur-perbaikan-ui
Git branch -d fitur-readme-dokumentasi

# --- 7. Push ke GitHub --------------------------------------------------
if ($RepoUrl -eq "") {
    Write-Host "`n-RepoUrl kosong -> berhenti sebelum push. Lanjutkan manual (lihat Praktik 4)." -ForegroundColor Yellow
    return
}
Judul "6. Hubungkan ke GitHub & push"
git remote get-url origin 2>$null | Out-Null
if ($LASTEXITCODE -eq 0) { Git remote set-url origin $RepoUrl } else { Git remote add origin $RepoUrl }
Git remote -v
Git branch -M main
Git push -u origin main
Write-Host "`nSelesai! Refresh halaman repositori GitHub kamu." -ForegroundColor Green
