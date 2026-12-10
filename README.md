# SIPENA – Sistem Informasi Penilaian Hasil Belajar

Aplikasi web penilaian hasil belajar siswa SMA berbasis Laravel, PHP, dan MySQL.
Dibuat untuk SMA Syech Ahmad Chatib Al-Minangkabawi.

Proyek UAS Bahasa Pemrograman III (PHP/MySQL), PTIK 5D.
Dosen pengampu: Ahmad Zaki, S.T., M.Kom.

**Pembuat:** Ichsanuz Zikra (NIM 2524121)
**Tema:** Sistem Informasi Penilaian Hasil Belajar
**Aplikasi online:** (diisi setelah hosting)

## Fitur
- Login dan logout dengan dua role: admin dan guru (middleware)
- Dashboard statistik dan grafik nilai (Chart.js)
- CRUD Siswa (dengan upload foto), Kelas, Mata Pelajaran, dan Guru
- Input nilai satu kelas sekaligus, nilai akhir dan predikat dihitung otomatis
- Pencarian, filter, dan pagination
- Laporan PDF: rapor siswa dan rekap nilai kelas (DomPDF)
- QR Code verifikasi laporan dengan tautan bertanda tangan digital

Nilai akhir = (Tugas × 30%) + (UTS × 30%) + (UAS × 40%).
Predikat: A ≥ 80, B ≥ 70, C ≥ 60, D < 60.

## Struktur Database
| Tabel | Isi | Relasi |
|---|---|---|
| users | akun admin dan guru | – |
| kelas | data kelas | 1 kelas punya banyak siswa |
| siswa | data siswa dan foto | milik 1 kelas |
| mata_pelajaran | daftar mata pelajaran | – |
| guru_mapel | pivot guru dan mapel | many-to-many users dan mata_pelajaran |
| nilai | tugas, UTS, UAS, nilai akhir, predikat | milik 1 siswa, 1 mapel, dan 1 guru penginput |

File SQL tersedia di `database/sipena.sql`.

## Cara Menjalankan di Komputer Lokal
```bash
git clone https://github.com/ichsanurzikra/sipena.git
cd sipena
composer install
cp .env.example .env
php artisan key:generate
```
Buat database kosong bernama `sipena`, lalu atur DB_DATABASE, DB_USERNAME, dan DB_PASSWORD di file `.env`. Setelah itu:
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Akun Demo
| Role | Email | Password |
|---|---|---|
| Admin | admin@sipena.test | password |
| Guru | guru@sipena.test | password |

## Teknologi
Laravel, PHP, MySQL, Blade, Chart.js, barryvdh/laravel-dompdf, simplesoftwareio/simple-qrcode