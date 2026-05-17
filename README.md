# SiGaji — Sistem Informasi Penggajian Karyawan

Aplikasi web manajemen gaji karyawan berbasis Laravel. Mengelola data karyawan, absensi, bonus, perhitungan gaji, dan laporan bulanan.

## Fitur

- **Dashboard** — ringkasan statistik harian dan chart kehadiran 7 hari terakhir
- **Karyawan** — CRUD data karyawan lengkap dengan foto, filter departemen & status
- **Absensi** — input absensi harian (satuan & massal), rekap per bulan, potongan otomatis
- **Bonus** — kelola bonus per jenis (kinerja, kehadiran, lembur, THR, dll)
- **Penggajian** — hitung gaji otomatis semua/per karyawan, finalisasi, cetak slip gaji
- **Laporan** — rekap gaji, absensi, bonus, dan statistik per departemen dengan chart; bisa dicetak

## Teknologi

- **Backend**: Laravel 11, PHP 8.2+
- **Database**: SQLite (default) / MySQL
- **Frontend**: Blade, Vanilla JS, Chart.js, Font Awesome

## Instalasi

```bash
# 1. Clone & install dependencies
composer install

# 2. Salin file environment
cp .env.example .env
php artisan key:generate

# 3. Jalankan migrasi & seeder (data contoh 10 karyawan)
php artisan migrate --seed

# 4. Buat symlink storage untuk foto
php artisan storage:link

# 5. Jalankan server
php artisan serve
```

Buka `http://localhost:8000`

## Struktur Modul

```
app/Http/Controllers/
├── DashboardController.php   # Halaman utama & statistik
├── EmployeeController.php    # CRUD karyawan
├── AttendanceController.php  # Absensi & potongan
├── BonusController.php       # Bonus karyawan
├── SalaryController.php      # Perhitungan & slip gaji
└── ReportController.php      # Laporan bulanan

resources/views/
├── layouts/app.blade.php     # Layout utama
├── dashboard.blade.php
├── employees/index.blade.php
├── attendances/index.blade.php
├── bonuses/index.blade.php
├── salaries/index.blade.php
└── reports/index.blade.php
```

## Aturan Potongan Absensi

| Status | Potongan |
|--------|----------|
| Hadir  | Tidak dipotong |
| Sakit  | Tidak dipotong (dengan surat) |
| Izin   | 0.5× gaji harian |
| Alpha  | 1.5× gaji harian |

Gaji harian = Gaji Pokok ÷ 22 hari kerja

## Rumus Gaji Bersih

```
Gaji Bersih = Gaji Pokok + Total Bonus - Total Potongan
```
