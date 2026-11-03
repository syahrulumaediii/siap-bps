# SiKAT — Sistem Informasi Kegiatan, Agenda, Perjalanan Dinas, Administrasi & SPJ Terpadu
**BPS Kabupaten Cirebon**

SiKAT adalah platform terintegrasi berbasis **Laravel 13 (Web & REST API Sanctum)** dan **Flutter (Mobile Native Android)** untuk mengelola penjadwalan agenda kegiatan, pencegahan bentrok jadwal & cuti, perjalanan dinas (SPPD), kuitansi & pengeluaran riil, pelacakan (*tracking*) SPJ/SPG sampai pencairan, surat-menyurat & disposisi, pelaporan Word/PDF/Excel, notifikasi multi-kanal (Internal, Email, WhatsApp), serta tanda tangan digital internal.

---

## Daftar Modul Sistem

1. **Autentikasi NIP & Multi-Role Permission (`pegawai`, `operator_tim`, `admin_umum`, `verifikator`, `admin_keuangan`, `pimpinan`)**
2. **Master Data Terpadu (Pegawai, Tim Kerja, Kegiatan, Kecamatan, Jenis Kepentingan)**
3. **Manajemen Agenda Kegiatan, Perjalanan Dinas & Pencegahan Bentrok Jadwal**
4. **Manajemen Cuti Pegawai & Kalender Interaktif FullCalendar**
5. **Dokumentasi Agenda Privat & Pelaporan Word (`.docx`) Berbasis Template**
6. **SPPD & Perhitungan Otomatis Biaya Perjalanan Dinas**
7. **Kuitansi (Otomatis Terbilang Bahasa Indonesia) & Pengeluaran Riil Terverifikasi**
8. **Tracking SPJ/SPG Transparan Sampai Pencairan (Timeline Riwayat Status)**
9. **Surat-Menyurat (Surat Masuk/Keluar) & Disposisi Berjenjang**
10. **Ekspor Dokumen & Rekap ke PDF (`barryvdh/laravel-dompdf`) dan Excel (`maatwebsite/excel`)**
11. **Notifikasi Otomatis Multi-Kanal (Database Internal, Email SMTP, WhatsApp Gateway)**
12. **Tanda Tangan Digital Internal (Hash Integritas SHA-256, Kode Verifikasi Unik, Siap Integrasi Provider Resmi)**
13. **REST API (`/api/v1/`) dengan Laravel Sanctum & Aplikasi Mobile Native Flutter (`sikat_mobile/`)**
14. **Audit Log Terpusat & Keamanan Storage Privat**

---

## Instalasi Lingkungan Pengembangan

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Untuk menjalankan pengujian otomatis:
```bash
# Backend Web & REST API
php artisan test

# Aplikasi Mobile Flutter (di dalam folder sikat_mobile/)
cd sikat_mobile
flutter analyze
flutter test
```

---

## Deployment ke cPanel (Import 1 File Database)

1. Buat database MySQL baru beserta user database pada menu **MySQL Databases** di cPanel.
2. Buka **phpMyAdmin**, pilih database yang baru dibuat, lalu klik tab **Import** dan unggah file `db_sikat.sql`.
3. Sesuaikan konfigurasi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `APP_URL`, dan `APP_ENV=production` pada file `.env`.
4. Jalankan optimasi aplikasi:
   ```bash
   php artisan storage:link
   php artisan optimize
   ```
