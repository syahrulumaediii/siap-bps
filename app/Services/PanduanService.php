<?php

namespace App\Services;

use App\Enums\Role;

class PanduanService
{
    /**
     * Daftar panduan lengkap seluruh modul & fitur utama SIAP-BPS (untuk halaman Info Panduan).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function semuaPanduan(): array
    {
        return [
            'dashboard' => [
                'key' => 'dashboard',
                'icon' => 'layout-dashboard',
                'title' => 'Dashboard & Pintasan Role',
                'subtitle' => 'Ringkasan metrik, pintasan cepat, dan pantauan aktivitas harian sesuai peran pengguna.',
                'category' => 'Utama & Penjadwalan',
                'roles' => ['Administrator', 'Pegawai', 'Pimpinan'],
                'summary' => 'Halaman pusat kendali untuk melihat ringkasan agenda aktif, status SPPD, antrean persetujuan, serta statistik pelaksanaan kegiatan di lingkungan BPS Kabupaten Cirebon.',
                'flow' => [
                    ['step' => '1', 'title' => 'Login / Pilih Role', 'desc' => 'Masuk ke sistem atau gunakan tombol pintasan role di topbar (Admin, Pegawai, Pimpinan).'],
                    ['step' => '2', 'title' => 'Pantau Ringkasan KPI', 'desc' => 'Lihat kartu statistik agenda bulan ini, SPPD aktif, dan status laporan kegiatan.'],
                    ['step' => '3', 'title' => 'Tindak Lanjuti Antrean', 'desc' => 'Klik pintasan agenda/dokumen yang menunggu laporan atau persetujuan.'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Lihat & Pantau',
                        'color' => 'blue',
                        'title' => 'Membaca Statistik & KPI Harian',
                        'steps' => [
                            'Kartu di baris atas menampilkan jumlah Agenda Bulan Ini, Kegiatan Aktif, Laporan Belum Diisi, serta total SPPD.',
                            'Daftar di bagian bawah menampilkan agenda terdekat dan dokumen yang memerlukan tindak lanjut segera.',
                        ],
                    ],
                    [
                        'badge' => 'Pintasan Cepat',
                        'color' => 'emerald',
                        'title' => 'Beralih Role (Admin / Pegawai / Pimpinan)',
                        'steps' => [
                            'Gunakan 3 tombol pil di topbar atas (Admin, Pegawai, Pimpinan) untuk berpindah akun secara instan tanpa perlu ketik ulang email/password.',
                            'Gunakan tombol aksi di kanan atas dashboard untuk langsung menuju Kalender atau Tambah Agenda.',
                        ],
                    ],
                ],
                'steps' => [
                    'Setelah login, sistem otomatis mengarahkan Anda ke Dashboard sesuai role (Admin, Pegawai, atau Pimpinan).',
                    'Perhatikan kartu indikator di bagian atas untuk memantau jumlah agenda aktif, laporan yang belum diisi, dan dokumen perjalanan dinas.',
                    'Gunakan tombol aksi cepat di pojok kanan atas (seperti "Lihat Kalender" atau "Tambah Agenda") untuk langsung memulai pekerjaan.',
                    'Untuk berpindah akun uji coba dengan cepat, gunakan 3 tombol shortcut (Admin, Pegawai, Pimpinan) pada bagian atas halaman.',
                ],
                'tips' => [
                    'Klik ikon informasi (i) di samping judul halaman mana pun untuk melihat flowchart dan panduan khusus halaman yang sedang Anda buka.',
                ],
            ],

            'kalender' => [
                'key' => 'kalender',
                'icon' => 'calendar-days',
                'title' => 'Kalender Agenda Terpadu',
                'subtitle' => 'Visualisasi jadwal kegiatan pegawai, perjalanan dinas, dan cuti secara interaktif.',
                'category' => 'Utama & Penjadwalan',
                'roles' => ['Administrator', 'Pegawai'],
                'summary' => 'Menampilkan jadwal kegiatan seluruh pegawai (untuk Admin) atau jadwal pribadi (untuk Pegawai) dalam tampilan kalender bulanan, mingguan, dan daftar untuk mencegah bentrok jadwal.',
                'flow' => [
                    ['step' => '1', 'title' => 'Buka Kalender', 'desc' => 'Pilih tampilan Bulan, Minggu, atau Daftar Agenda pada kalender.'],
                    ['step' => '2', 'title' => 'Filter Jadwal', 'desc' => 'Saring berdasarkan Tim, Pegawai, Kegiatan, atau Jenis Kepentingan.'],
                    ['step' => '3', 'title' => 'Klik Tanggal / Event', 'desc' => 'Klik tanggal kosong untuk tambah agenda baru atau klik event untuk lihat detail.'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Lihat (Read)',
                        'color' => 'blue',
                        'title' => 'Melihat & Memfilter Jadwal Kalender',
                        'steps' => [
                            'Buka menu "Kalender Agenda" (Admin) atau "Kalender Saya" (Pegawai).',
                            'Pilih filter Pegawai, Tim Kerja, Kegiatan, atau Jenis Kepentingan di bagian atas untuk menyaring tampilan.',
                            'Gunakan tombol navigasi Bulan / Minggu / Daftar di kanan atas kalender.',
                        ],
                    ],
                    [
                        'badge' => 'Tambah (Create)',
                        'color' => 'emerald',
                        'title' => 'Menambah Agenda Langsung dari Tanggal Kalender',
                        'steps' => [
                            'Klik pada kotak tanggal mana pun di dalam kalender.',
                            'Sistem akan membuka halaman Tambah Agenda dengan Tanggal Mulai yang sudah terisi otomatis sesuai tanggal yang diklik.',
                        ],
                    ],
                    [
                        'badge' => 'DetailEvent',
                        'color' => 'amber',
                        'title' => 'Melihat Rincian Kegiatan dari Pita Kalender',
                        'steps' => [
                            'Klik pada pita berwarna di dalam kalender untuk memunculkan informasi ringkas kegiatan, pegawai pelaksana, dan tujuan.',
                            'Klik tombol buka detail untuk menuju halaman Detail Agenda.',
                        ],
                    ],
                ],
                'steps' => [
                    'Buka menu "Kalender Agenda" (Admin) atau "Kalender Saya" (Pegawai) di sidebar.',
                    'Gunakan filter di bagian atas kalender untuk menyaring tampilan jadwal per pegawai, tim kerja, atau kegiatan.',
                    'Klik langsung pada tanggal di kalender untuk membuka form "Tambah Agenda" dengan tanggal yang otomatis terisi.',
                    'Klik pada salah satu pita kegiatan di kalender untuk melihat popup rincian cepat atau membuka halaman detail agenda.',
                ],
                'tips' => [
                    'Warna pada pita kalender mengikuti warna Master Kegiatan sehingga mudah dibedakan secara visual.',
                    'Hari libur dan cuti pegawai juga ditandai agar penugasan tidak bertabrakan dengan jadwal cuti.',
                ],
            ],

            'agenda' => [
                'key' => 'agenda',
                'icon' => 'clipboard-list',
                'title' => 'Manajemen Agenda & Surat Tugas',
                'subtitle' => 'CRUD penjadwalan tugas, integrasi Nomor Surat Tugas Google Sheet, dokumentasi, dan laporan.',
                'category' => 'Utama & Penjadwalan',
                'roles' => ['Administrator', 'Pegawai'],
                'summary' => 'Fitur inti untuk mencatat penugasan pegawai, memilih atau mengetik Nomor Surat Tugas dengan cepat, memvalidasi bentrok jadwal/cuti secara otomatis, serta mengunggah dokumentasi dan laporan kegiatan.',
                'flow' => [
                    ['step' => '1', 'title' => 'Buat Agenda Baru', 'desc' => 'Klik "Tambah Agenda" lalu pilih Pegawai, Kegiatan, dan jenis lokasi tujuan.'],
                    ['step' => '2', 'title' => 'Isi No. Surat Tugas', 'desc' => 'Pilih nomor terbaru dari dropdown Google Sheet "Surat Tugas ok" atau ketik manual dengan format cepat B-.../32090/KP..../2026.'],
                    ['step' => '3', 'title' => 'Validasi Jadwal', 'desc' => 'Sistem memeriksa otomatis apakah pegawai sedang cuti atau memiliki agenda lain di tanggal tersebut.'],
                    ['step' => '4', 'title' => 'Isi Laporan & Dokumentasi', 'desc' => 'Setelah kegiatan selesai, unggah foto dokumentasi dan isi ringkasan laporan kegiatan.'],
                    ['step' => '5', 'title' => 'Unduh Laporan / Buat SPPD', 'desc' => 'Unduh dokumen Laporan Kegiatan / Paket Translok (Word & PDF) atau lanjutkan membuat SPPD.'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Tambah (Create)',
                        'color' => 'emerald',
                        'title' => 'Cara Membuat Agenda & Mengisi Nomor Surat Tugas',
                        'steps' => [
                            'Buka menu "Manajemen Agenda" (Admin) atau "Agenda Saya" (Pegawai), lalu klik tombol "+ Tambah Agenda".',
                            'Pilih Pegawai Pelaksana (khusus Admin), Kegiatan, dan Jenis Kepentingan.',
                            'Isi Nomor Surat Tugas dengan 2 cara mudah: (a) Klik tombol "Pilih dari Sheet" untuk mengambil nomor terbaru dari tab "Surat Tugas ok" di Google Sheet, atau (b) Klik langsung kolom input untuk mengetik manual dengan format otomatis B-/32090/KP./2026 (ketik angka setelah B-, lalu tekan "/" untuk lompat ke setelah KP.).',
                            'Pilih lokasi tujuan (Kecamatan/Desa atau Luar Daerah), isi Tanggal Mulai & Tanggal Selesai, lalu klik "Simpan Agenda".',
                        ],
                    ],
                    [
                        'badge' => 'Lihat & Filter (Read)',
                        'color' => 'blue',
                        'title' => 'Cara Mencari, Memfilter & Melihat Detail Agenda',
                        'steps' => [
                            'Gunakan filter Pegawai, Tim, Kegiatan, Jenis, Bulan, Tahun, dan Status Laporan di bagian atas halaman daftar agenda.',
                            'Geser (scroll) tabel ke arah samping kanan untuk melihat kolom "AKSI", lalu klik ikon Mata (Lihat Detail).',
                            'Di halaman Detail Agenda, Anda dapat melihat rincian tugas, galeri dokumentasi, serta tombol "Unduh Dokumen" (Laporan Kegiatan & Paket Translok Word/PDF).',
                        ],
                    ],
                    [
                        'badge' => 'Ubah & Laporan (Update)',
                        'color' => 'amber',
                        'title' => 'Cara Mengedit Agenda, Mengisi Laporan & Upload Dokumentasi',
                        'steps' => [
                            'Geser tabel agenda ke kanan lalu klik ikon Pensil (Ubah), atau klik tombol "Ubah Agenda" di halaman Detail Agenda.',
                            'Perbarui jadwal/lokasi bila ada revisi, lalu gulir ke bawah ke bagian "Laporan Pelaksanaan Kegiatan".',
                            'Isi uraian hasil kegiatan, permasalahan, dan solusi, serta unggah foto dokumentasi lapangan (JPG/PNG), kemudian klik Simpan.',
                        ],
                    ],
                    [
                        'badge' => 'Hapus (Delete)',
                        'color' => 'rose',
                        'title' => 'Cara Menghapus Agenda Kegiatan',
                        'steps' => [
                            'Geser tabel Manajemen Agenda ke ujung kanan pada baris agenda yang ingin dihapus.',
                            'Klik ikon Tempat Sampah (Hapus) atau tombol "Hapus" di halaman Detail Agenda, lalu konfirmasi penghapusan pada popup yang muncul.',
                        ],
                    ],
                ],
                'steps' => [
                    'Masuk ke menu "Manajemen Agenda" (Admin) atau "Agenda Saya" (Pegawai), lalu klik tombol "Tambah Agenda".',
                    'Pada kolom "Nomor Surat Tugas", klik tombol "Pilih dari Sheet" untuk mengambil nomor terbaru dari Google Spreadsheet (tab "Surat Tugas ok"), atau langsung klik di kolom input untuk mengetik manual menggunakan template otomatis B-/32090/KP./2026 (tekan "/" atau Tab untuk lompat antar bagian).',
                    'Pilih Pegawai, Kegiatan, Jenis Kepentingan, Tipe Tempat (Dalam Kabupaten/Kecamatan atau Luar Daerah), serta rentang Tanggal Mulai dan Tanggal Selesai.',
                    'Simpan agenda. Dari halaman Detail Agenda, Anda dapat mengunggah foto dokumentasi, mengisi laporan pelaksanaan, mengunduh Laporan Word/PDF, atau langsung menekan tombol "Buat SPPD".',
                ],
                'tips' => [
                    'Pada tabel Manajemen Agenda, geser (scroll) tabel ke arah kanan untuk mengakses tombol Aksi (Detail, Ubah, Hapus).',
                    'Pengambilan Nomor Surat Tugas dari Google Sheet bersifat Read-Only (hanya baca) sehingga tidak akan mengubah isi Google Sheet Anda.',
                ],
            ],

            'sppd' => [
                'key' => 'sppd',
                'icon' => 'file-text',
                'title' => 'Surat Perintah Perjalanan Dinas (SPPD)',
                'subtitle' => 'CRUD dokumen SPPD, rincian anggaran biaya perjalanan, persetujuan, dan unduh Word/PDF.',
                'category' => 'Perjalanan Dinas & Keuangan',
                'roles' => ['Administrator', 'Pegawai', 'Pimpinan'],
                'summary' => 'Mengelola dokumen SPPD yang terhubung langsung dengan Agenda kegiatan dan Nomor Surat Tugas, menghitung komponen biaya perjalanan dinas secara otomatis, serta menghasilkan cetakan SPPD standar BPS.',
                'flow' => [
                    ['step' => '1', 'title' => 'Pilih Agenda Dasar', 'desc' => 'Buat SPPD dari halaman Detail Agenda atau menu SPPD dengan memilih agenda terkait.'],
                    ['step' => '2', 'title' => 'Lengkapi Rute & Biaya', 'desc' => 'Nomor Surat Tugas terisi otomatis dari agenda; lengkapi alat angkut dan komponen biaya.'],
                    ['step' => '3', 'title' => 'Status Persetujuan', 'desc' => 'Jika dibuat oleh Admin, SPPD langsung berstatus "Disetujui". Jika dibuat Pegawai, ajukan untuk diverifikasi.'],
                    ['step' => '4', 'title' => 'Unduh Word / PDF', 'desc' => 'Unduh dokumen SPPD siap cetak (.docx / .pdf) dengan Nomor Surat Tugas yang sudah terformat.'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Tambah (Create)',
                        'color' => 'emerald',
                        'title' => 'Cara Membuat SPPD Baru (Admin vs Pegawai)',
                        'steps' => [
                            'Klik tombol "Buat SPPD" dari menu SPPD atau langsung dari halaman Detail Agenda.',
                            'Pilih Agenda Kegiatan; Nomor Surat Tugas, nama pegawai, tujuan, dan tanggal akan terisi otomatis.',
                            'Isi Alat Angkut, Pejabat Pemberi Tugas, dan tambahkan baris Rincian Komponen Biaya (Volume × Tarif Satuan).',
                            'Klik Simpan: jika dibuat oleh Administrator, status SPPD langsung "Disetujui". Jika dibuat oleh Pegawai, status awal adalah "Draft" untuk kemudian diajukan.',
                        ],
                    ],
                    [
                        'badge' => 'Lihat & Cetak (Read)',
                        'color' => 'blue',
                        'title' => 'Cara Melihat Detail & Mengunduh Cetakan Word/PDF SPPD',
                        'steps' => [
                            'Buka menu "SPPD" / "SPPD Saya", lalu klik salah satu baris SPPD untuk membuka halaman Detail SPPD.',
                            'Klik tombol "Unduh Dokumen" di pojok kanan atas untuk mengunduh cetakan SPPD format Word (.docx) atau PDF (.pdf) yang otomatis mencantumkan Nomor Surat Tugas.',
                            // 'Di halaman daftar SPPD, Anda juga dapat menekan tombol "Export Excel" untuk mengunduh rekap daftar SPPD.',
                        ],
                    ],
                    [
                        'badge' => 'Ubah & Verifikasi (Update)',
                        'color' => 'amber',
                        'title' => 'Cara Mengubah SPPD & Memproses Tindakan Dokumen',
                        'steps' => [
                            'Klik tombol "Ubah SPPD" di kanan atas halaman Detail SPPD untuk memperbarui rute, angkutan, atau rincian biaya.',
                            'Pada kartu "Tindakan Dokumen" di sebelah kanan: Pegawai dapat menekan "Ajukan SPPD", sedangkan Administrator / Pimpinan dapat menekan "Setujui SPPD", "Minta Revisi", atau "Tolak SPPD".',
                        ],
                    ],
                    [
                        'badge' => 'Hapus (Delete)',
                        'color' => 'rose',
                        'title' => 'Cara Menghapus Dokumen SPPD',
                        'steps' => [
                            'Buka halaman Detail SPPD lalu klik tombol merah "Hapus" di pojok kanan atas (atau ikon hapus di tabel daftar SPPD).',
                            'Konfirmasi penghapusan pada dialog yang tampil.',
                        ],
                    ],
                ],
                'steps' => [
                    'Buka menu "SPPD" lalu klik "Buat SPPD" (atau klik tombol "Buat SPPD" langsung dari halaman Detail Agenda).',
                    'Pilih Agenda Kegiatan; sistem akan otomatis menarik Nomor Surat Tugas, nama pegawai, kota tujuan, dan tanggal perjalanan.',
                    'Tambahkan baris rincian komponen biaya (Uang Harian, Transport, Penginapan, dsb.) beserta volume dan tarif satuannya.',
                    'Klik "Simpan SPPD". Apabila Anda login sebagai Administrator, SPPD langsung berstatus "Disetujui". Apabila login sebagai Pegawai, klik "Ajukan SPPD untuk Verifikasi" pada halaman detail.',
                    'Klik tombol "Unduh Dokumen" di halaman detail SPPD untuk mengunduh file Word (.docx) atau PDF (.pdf) yang sudah otomatis mencantumkan Nomor Surat Tugas.',
                ],
                'tips' => [
                    'Nomor Surat Tugas bersifat unik untuk setiap SPPD dan langsung digunakan pada cetakan template Surat Tugas / SPPD.',
                    'Jika tanggal SPPD berada di luar rentang tanggal agenda atau pengeluaran riil melebihi pagu, sistem akan menampilkan banner peringatan otomatis.',
                ],
            ],

            'pengeluaran' => [
                'key' => 'pengeluaran',
                'icon' => 'currency-dollar',
                'title' => 'Pengeluaran Riil, Verifikasi & Kwitansi',
                'subtitle' => 'CRUD pengeluaran riil perjalanan dinas, verifikasi nota 3 role, dan penerbitan Kwitansi.',
                'category' => 'Perjalanan Dinas & Keuangan',
                'roles' => ['Administrator', 'Pegawai', 'Pimpinan'],
                'summary' => 'Mencatat realisasi pengeluaran riil selama perjalanan dinas, membandingkannya dengan pagu biaya SPPD, memverifikasi bukti pengeluaran sesuai role (Admin, Pimpinan, Pegawai), serta menerbitkan Kwitansi resmi BPS dalam format Word & PDF.',
                'flow' => [
                    ['step' => '1', 'title' => 'Buka SPPD Terkait', 'desc' => 'Dari Detail SPPD, klik tombol "Pengeluaran Riil & Kuitansi".'],
                    ['step' => '2', 'title' => 'Catat Item & Bukti', 'desc' => 'Input pengeluaran & nota (otomatis Diverifikasi jika oleh Admin, atau Diajukan jika oleh Pegawai).'],
                    ['step' => '3', 'title' => 'Verifikasi Pengeluaran', 'desc' => 'Admin / Pimpinan memeriksa bukti nota dan klik Setujui atau Minta Revisi.'],
                    ['step' => '4', 'title' => 'Buat & Cetak Kwitansi', 'desc' => 'Terbitkan Kwitansi pembayaran SPPD dan unduh Daftar Pengeluaran Riil & Kwitansi.'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Tambah (Create)',
                        'color' => 'emerald',
                        'title' => 'Cara Menambah Pengeluaran Riil & Membuat Kwitansi',
                        'steps' => [
                            'Dari halaman Detail SPPD, klik tombol "Pengeluaran Riil & Kuitansi".',
                            'Klik "+ Tambah Pengeluaran": isi Tanggal, Jenis Pengeluaran, Uraian, Nominal (Rp), dan unggah foto/PDF nota. Jika diinput oleh Admin langsung berstatus "Diverifikasi"; jika oleh Pegawai otomatis berstatus "Diajukan".',
                            'Untuk membuat Kwitansi: klik tombol "Buat Kuitansi", isi Tanggal, Nama Penerima, dan Nominal (kalimat Terbilang terisi otomatis), lalu klik Simpan.',
                        ],
                    ],
                    [
                        'badge' => 'Verifikasi (Admin/Pimpinan)',
                        'color' => 'blue',
                        'title' => 'Cara Memverifikasi Pengeluaran Riil (Admin & Pimpinan)',
                        'steps' => [
                            'Buka menu "Verifikasi Pengeluaran" di sidebar (atau buka langsung halaman Pengeluaran Riil pada SPPD terkait).',
                            'Periksa kesesuaian Uraian, Nominal, dan file pada kolom "Bukti Nota".',
                            'Klik tombol hijau "Setujui" untuk menyetujui dalam 1 klik, atau klik tombol "Keputusan" untuk memilih Minta Revisi / Tolak beserta catatan verifikator.',
                        ],
                    ],
                    [
                        'badge' => 'Ubah & Revisi (Update)',
                        'color' => 'amber',
                        'title' => 'Cara Mengedit Pengeluaran Riil / Menindaklanjuti Revisi',
                        'steps' => [
                            'Klik ikon Pensil (Ubah) pada baris pengeluaran riil atau kwitansi yang ingin diperbaiki.',
                            'Perbarui nominal/uraian atau tambahkan berkas bukti nota baru, lalu klik "Simpan Perubahan".',
                            'Bagi Pegawai, menyimpan perubahan pada item yang berstatus Revisi/Ditolak akan otomatis mengajukannya kembali ke antrean verifikasi.',
                        ],
                    ],
                    [
                        'badge' => 'Hapus & Unduh (Delete/Export)',
                        'color' => 'rose',
                        'title' => 'Cara Menghapus Item & Mengunduh Dokumen Word/PDF/Excel',
                        'steps' => [
                            'Untuk menghapus pengeluaran atau kwitansi, klik ikon Tempat Sampah (Hapus) pada baris tabel.',
                            'Untuk mengunduh Daftar Pengeluaran Riil, klik dropdown "Unduh Berkas" di kanan atas lalu pilih format DOCX, PDF, atau Rekap Excel (XLSX).',
                            'Untuk mengunduh Kwitansi, klik tombol "Word" atau "PDF" pada baris tabel Kwitansi.',
                        ],
                    ],
                ],
                'steps' => [
                    'Masuk ke halaman Detail SPPD, lalu klik tombol "Pengeluaran Riil & Kuitansi".',
                    'Klik "Tambah Pengeluaran" untuk mencatat biaya aktual di lapangan beserta unggahan nota/bukti bayar.',
                    'Pantau perbandingan antara Total Realisasi Riil dengan Pagu Estimasi Biaya SPPD pada kartu ringkasan.',
                    'Untuk Admin & Pimpinan, buka menu "Verifikasi Pengeluaran" untuk memeriksa bukti nota pegawai dan klik tombol "Setujui" (1-klik) atau "Keputusan" (untuk Revisi/Tolak).',
                    'Buat data Kwitansi pada bagian Kwitansi SPPD, lalu unduh dokumen Daftar Pengeluaran Riil maupun Kwitansi dalam format Word (.docx) atau PDF (.pdf).',
                ],
                'tips' => [
                    'Jika pengeluaran riil diinput langsung oleh Administrator, statusnya otomatis langsung "Diverifikasi".',
                ],
            ],

            'spj' => [
                'key' => 'spj',
                'icon' => 'chart-bar',
                'title' => 'Tracking SPJ (Aplikasi PASTI SPJ)',
                'subtitle' => 'Tautan langsung menuju aplikasi eksternal pemantauan berkas SPJ (https://pasti-spj-batam.vercel.app/).',
                'category' => 'Perjalanan Dinas & Keuangan',
                'roles' => ['Administrator', 'Pegawai', 'Pimpinan'],
                'summary' => 'Menu Tracking SPJ pada sidebar menghubungkan SIAP-BPS secara langsung ke aplikasi eksternal PASTI SPJ (https://pasti-spj-batam.vercel.app/) untuk memantau posisi dan progres pencairan berkas SPJ.',
                'flow' => [
                    ['step' => '1', 'title' => 'Selesaikan Dokumen SPPD', 'desc' => 'Siapkan cetakan SPPD, Laporan Kegiatan, Pengeluaran Riil, dan Kwitansi di SIAP-BPS.'],
                    ['step' => '2', 'title' => 'Klik Menu Tracking SPJ', 'desc' => 'Klik menu "Tracking SPJ" pada sidebar kiri dari role mana pun.'],
                    ['step' => '3', 'title' => 'Buka Aplikasi PASTI SPJ', 'desc' => 'Browser otomatis membuka halaman https://pasti-spj-batam.vercel.app/.'],
                    ['step' => '4', 'title' => 'Pantau Status Berkas', 'desc' => 'Lakukan pelacakan progres verifikasi dan pencairan SPJ pada aplikasi tersebut.'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Akses Eksternal',
                        'color' => 'blue',
                        'title' => 'Cara Membuka Aplikasi Tracking SPJ',
                        'steps' => [
                            'Klik menu "Tracking SPJ" pada sidebar kiri (tersedia untuk Admin, Pegawai, dan Pimpinan).',
                            'Browser akan langsung membuka tab baru menuju aplikasi PASTI SPJ (https://pasti-spj-batam.vercel.app/).',
                        ],
                    ],
                ],
                'steps' => [
                    'Pastikan dokumen pendukung perjalanan dinas (SPPD, Laporan Kegiatan, Daftar Pengeluaran Riil, dan Kwitansi) telah selesai diunduh dari SIAP-BPS.',
                    'Klik menu "Tracking SPJ" yang terdapat pada sidebar navigasi utama.',
                    'Sistem akan langsung membuka aplikasi eksternal https://pasti-spj-batam.vercel.app/ pada tab baru.',
                ],
                'tips' => [
                    'Menu Tracking SPJ tersedia di semua role (Administrator, Pegawai, dan Pimpinan) dan selalu mengarah langsung ke https://pasti-spj-batam.vercel.app/.',
                ],
            ],

            'persetujuan' => [
                'key' => 'persetujuan',
                'icon' => 'shield-check',
                'title' => 'Panel Verifikasi & Persetujuan Dokumen',
                'subtitle' => 'Pusat persetujuan bertahap untuk Pimpinan dan Administrator.',
                'category' => 'Perjalanan Dinas & Keuangan',
                'roles' => ['Administrator', 'Pimpinan'],
                'summary' => 'Memudahkan Pimpinan dan Administrator meninjau dokumen SPPD dan Agenda yang diajukan pegawai, memberikan persetujuan, meminta revisi, atau membubuhkan tanda tangan digital.',
                'flow' => [
                    ['step' => '1', 'title' => 'Buka Menu Persetujuan', 'desc' => 'Lihat daftar dokumen yang sedang menunggu tindakan verifikasi/persetujuan Anda.'],
                    ['step' => '2', 'title' => 'Tinjau Rincian Dokumen', 'desc' => 'Periksa kesesuaian jadwal, dasar surat tugas, dan rincian biaya.'],
                    ['step' => '3', 'title' => 'Ambil Keputusan', 'desc' => 'Klik "Setujui", "Minta Revisi" (dengan catatan), atau "Tolak".'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Lihat Antrean (Read)',
                        'color' => 'blue',
                        'title' => 'Cara Melihat Dokumen yang Menunggu Persetujuan',
                        'steps' => [
                            'Login sebagai Pimpinan atau Administrator, lalu klik menu "Persetujuan" pada sidebar.',
                            'Saring berdasarkan jenis modul (SPPD / Agenda) atau status pengajuan.',
                        ],
                    ],
                    [
                        'badge' => 'Keputusan (Approve/Reject)',
                        'color' => 'emerald',
                        'title' => 'Cara Menyetujui, Meminta Revisi, atau Menolak Dokumen',
                        'steps' => [
                            'Buka detail dokumen yang diajukan.',
                            'Pada kartu "Tindakan Dokumen" di sebelah kanan, klik "Setujui SPPD" untuk mengesahkan, atau klik "Minta Revisi" / "Tolak SPPD" dengan mengisi alasan pada kolom catatan.',
                        ],
                    ],
                ],
                'steps' => [
                    'Login sebagai Pimpinan atau Administrator, lalu buka menu "Persetujuan" atau langsung buka dokumen SPPD terkait.',
                    'Klik dokumen yang berstatus "Diajukan" atau "Diperiksa" untuk melihat detail lengkapnya.',
                    'Pada panel "Tindakan Dokumen" di sebelah kanan, pilih tombol "Setujui SPPD", "Minta Revisi", atau "Tolak SPPD".',
                ],
                'tips' => [
                    'SPPD yang dibuat langsung oleh Administrator otomatis disetujui sehingga tidak perlu melewati antrean pengajuan.',
                ],
            ],

            'cuti' => [
                'key' => 'cuti',
                'icon' => 'calendar-off',
                'title' => 'Manajemen Data Cuti Pegawai',
                'subtitle' => 'CRUD jadwal cuti pegawai yang terintegrasi dengan deteksi bentrok agenda.',
                'category' => 'Utama & Penjadwalan',
                'roles' => ['Administrator', 'Pegawai'],
                'summary' => 'Mencatat periode cuti pegawai agar terlihat pada Kalender Agenda dan otomatis mencegah pegawai dijadwalkan pada kegiatan perjalanan dinas di tanggal yang sedang cuti.',
                'flow' => [
                    ['step' => '1', 'title' => 'Buka Menu Cuti', 'desc' => 'Admin membuka "Data Cuti" atau Pegawai membuka "Cuti Saya".'],
                    ['step' => '2', 'title' => 'Input Periode Cuti', 'desc' => 'Pilih pegawai, jenis cuti, tanggal mulai, tanggal selesai, dan keterangan.'],
                    ['step' => '3', 'title' => 'Sinkronisasi Kalender', 'desc' => 'Sistem otomatis menandai kalender dan mengaktifkan proteksi bentrok agenda.'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Tambah (Create)',
                        'color' => 'emerald',
                        'title' => 'Cara Menambah Data Cuti Pegawai (Admin)',
                        'steps' => [
                            'Buka menu "Data Cuti" pada sidebar Administrator, lalu klik tombol "+ Tambah Cuti".',
                            'Pilih nama Pegawai, Jenis Cuti, Tanggal Mulai, Tanggal Selesai, dan Keterangan, lalu klik Simpan.',
                        ],
                    ],
                    [
                        'badge' => 'Lihat & Filter (Read)',
                        'color' => 'blue',
                        'title' => 'Cara Melihat & Memfilter Daftar Cuti (Admin & Pegawai)',
                        'steps' => [
                            'Admin dapat memfilter daftar cuti berdasarkan Pegawai, Jenis Cuti, Bulan, dan Tahun di menu "Data Cuti".',
                            'Pegawai dapat melihat riwayat dan jadwal cuti pribadinya melalui menu "Cuti Saya".',
                        ],
                    ],
                    [
                        'badge' => 'Ubah & Hapus (Update/Delete)',
                        'color' => 'amber',
                        'title' => 'Cara Mengubah atau Menghapus Data Cuti (Admin)',
                        'steps' => [
                            'Pada tabel Data Cuti, klik ikon Pensil untuk mengubah tanggal/keterangan cuti.',
                            'Klik ikon Tempat Sampah untuk menghapus data cuti apabila terjadi pembatalan cuti.',
                        ],
                    ],
                ],
                'steps' => [
                    'Untuk Administrator, buka menu "Data Cuti" lalu klik "Tambah Data Cuti" untuk mencatat jadwal cuti pegawai.',
                    'Untuk Pegawai, buka menu "Cuti Saya" untuk melihat riwayat dan jadwal cuti pribadi yang tercatat.',
                    'Saat membuat Agenda di tanggal yang beririsan dengan cuti, sistem akan memberi peringatan otomatis.',
                ],
                'tips' => [
                    'Pastikan data cuti diinput sebelum penjadwalan kegiatan bulanan agar kalender tim selalu akurat.',
                ],
            ],

            'rekap' => [
                'key' => 'rekap',
                'icon' => 'chart-bar',
                'title' => 'Rekapitulasi & Ekspor Laporan',
                'subtitle' => 'Analisis dan ekspor rekap kegiatan per Kegiatan, Pegawai, Periode, Tujuan, dan Kepentingan.',
                'category' => 'Pelaporan & Rekapitulasi',
                'roles' => ['Administrator', 'Pimpinan'],
                'summary' => 'Menyajikan laporan rekapitulasi terstruktur dari seluruh aktivitas penugasan pegawai, lengkap dengan fitur cetak dan ekspor ke format Excel (.xlsx), Word (.docx), dan PDF (.pdf).',
                'flow' => [
                    ['step' => '1', 'title' => 'Pilih Jenis Rekap', 'desc' => 'Buka submenu Rekap (Per Kegiatan, Pegawai, Periode, Tujuan, atau Jenis Kepentingan).'],
                    ['step' => '2', 'title' => 'Terapkan Filter', 'desc' => 'Pilih rentang bulan, tahun, tim kerja, atau kata kunci yang diinginkan.'],
                    ['step' => '3', 'title' => 'Ekspor Dokumen', 'desc' => 'Klik tombol Export Excel, Unduh Word, atau Unduh PDF sesuai kebutuhan laporan.'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Lihat & Filter (Read)',
                        'color' => 'blue',
                        'title' => '5 Jenis Dimensi Rekapitulasi',
                        'steps' => [
                            'Per Kegiatan: Melihat jumlah penugasan dan personel pada setiap master kegiatan.',
                            'Per Pegawai: Melihat beban kerja dan frekuensi perjalanan dinas masing-masing pegawai.',
                            'Per Periode, Per Tujuan, & Jenis Kepentingan: Menganalisis sebaran kegiatan menurut waktu, kecamatan tujuan, dan kategori tugas.',
                        ],
                    ],
                    [
                        'badge' => 'Ekspor (Excel/Word/PDF)',
                        'color' => 'emerald',
                        'title' => 'Cara Mengunduh Laporan Rekapitulasi',
                        'steps' => [
                            'Pilih filter Bulan, Tahun, atau Tim terlebih dahulu di bagian atas halaman rekap.',
                            'Klik tombol "Export Excel", "Unduh Word", atau "Unduh PDF" di pojok kanan atas untuk mengunduh dokumen sesuai filter aktif.',
                        ],
                    ],
                ],
                'steps' => [
                    'Pada sidebar menu "Rekap", pilih salah satu dimensi rekapitulasi yang dibutuhkan.',
                    'Atur filter periode (Bulan & Tahun), Tim, atau Pegawai, lalu klik "Terapkan Filter".',
                    'Tinjau tabel rekapitulasi yang ditampilkan di layar.',
                    'Gunakan tombol "Export Excel", "Unduh Word", atau "Unduh PDF" di kanan atas untuk mengunduh laporan resmi.',
                ],
                'tips' => [
                    'Filter yang Anda pilih di layar akan otomatis diterapkan juga pada hasil unduhan Excel, Word, dan PDF.',
                ],
            ],

            'master' => [
                'key' => 'master',
                'icon' => 'layers',
                'title' => 'Master Data (Pegawai, Tim, Kegiatan, Kecamatan, Kepentingan)',
                'subtitle' => 'CRUD data referensi utama sebagai fondasi penjadwalan dan pelaporan SIAP-BPS.',
                'category' => 'Master Data & Konfigurasi',
                'roles' => ['Administrator'],
                'summary' => 'Mengelola data induk Pegawai, Tim Kerja, Kegiatan (beserta warna kalender), Kecamatan tujuan, dan Jenis Kepentingan yang digunakan di seluruh formulir aplikasi.',
                'flow' => [
                    ['step' => '1', 'title' => 'Pilih Menu Master', 'desc' => 'Buka menu Pegawai, Tim, Kegiatan, Kecamatan, atau Jenis Kepentingan.'],
                    ['step' => '2', 'title' => 'Tambah / Ubah Data', 'desc' => 'Lengkapi atribut master seperti NIP, Jabatan, Kode Kegiatan, atau Warna Kalender.'],
                    ['step' => '3', 'title' => 'Siap Digunakan', 'desc' => 'Data master langsung tampil sebagai pilihan di form Agenda, SPPD, dan Rekap.'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Tambah (Create)',
                        'color' => 'emerald',
                        'title' => 'Cara Menambah Data Master Baru',
                        'steps' => [
                            'Pilih menu Master Data di sidebar (Pegawai, Tim, Kegiatan, Kecamatan, atau Jenis Kepentingan).',
                            'Klik tombol "+ Tambah ..." di pojok kanan atas.',
                            'Lengkapi kolom wajib (misalnya Nama, NIP, Role & Tim pada Pegawai; atau Kode, Nama & Warna pada Kegiatan), lalu klik Simpan.',
                        ],
                    ],
                    [
                        'badge' => 'Lihat & Cari (Read)',
                        'color' => 'blue',
                        'title' => 'Cara Mencari & Memfilter Master Data',
                        'steps' => [
                            'Gunakan kolom pencarian kata kunci atau dropdown filter di bagian atas tabel Master Data.',
                            'Periksa jumlah agenda/pegawai terkait yang ditampilkan pada kolom ringkasan tabel.',
                        ],
                    ],
                    [
                        'badge' => 'Ubah (Update)',
                        'color' => 'amber',
                        'title' => 'Cara Mengubah Data Master',
                        'steps' => [
                            'Klik ikon Pensil (Ubah) pada baris data yang ingin diperbarui.',
                            'Ubah informasi yang diperlukan lalu klik Simpan Perubahan; seluruh agenda/laporan terkait akan otomatis mengikuti pembaruan.',
                        ],
                    ],
                    [
                        'badge' => 'Hapus (Delete)',
                        'color' => 'rose',
                        'title' => 'Cara Menghapus Data Master & Proteksi Relasi',
                        'steps' => [
                            'Klik ikon Tempat Sampah (Hapus) pada baris data master.',
                            'Catatan: Data master yang masih digunakan oleh Agenda/SPPD aktif dilindungi agar tidak merusak histori laporan.',
                        ],
                    ],
                ],
                'steps' => [
                    'Buka salah satu menu di bawah grup "Master Data" pada sidebar Administrator.',
                    'Gunakan kolom pencarian untuk memeriksa apakah data sudah terdaftar.',
                    'Klik tombol "Tambah ..." di pojok kanan atas untuk menambahkan referensi baru, atau ikon pensil untuk memperbarui data.',
                ],
                'tips' => [
                    'Saat menambah Master Kegiatan, pilih warna yang kontras agar tampilan pada Kalender Agenda mudah dibaca.',
                ],
            ],

            'pengaturan' => [
                'key' => 'pengaturan',
                'icon' => 'shield-check',
                'title' => 'Pengaturan Laporan, Template, Role & Audit Log',
                'subtitle' => 'Konfigurasi pejabat penandatangan, kop surat, template dokumen, hak akses, dan log aktivitas.',
                'category' => 'Master Data & Konfigurasi',
                'roles' => ['Administrator'],
                'summary' => 'Mengatur parameter global cetakan laporan (nama Kepala Kantor, PPK, Bendahara, alamat instansi), mengunggah template Word kustom, mengatur alur persetujuan, serta memantau rekam jejak Audit Log.',
                'flow' => [
                    ['step' => '1', 'title' => 'Pengaturan Laporan', 'desc' => 'Atur nama & NIP pejabat penandatangan serta identitas kantor BPS.'],
                    ['step' => '2', 'title' => 'Template & Alur', 'desc' => 'Kelola file template laporan (.docx) dan tahapan persetujuan dokumen.'],
                    ['step' => '3', 'title' => 'Pantau Audit Log', 'desc' => 'Periksa riwayat perubahan data untuk keamanan dan akuntabilitas.'],
                ],
                'crud_guides' => [
                    [
                        'badge' => 'Ubah Konfigurasi',
                        'color' => 'amber',
                        'title' => 'Pengaturan Laporan & Pejabat Penandatangan',
                        'steps' => [
                            'Buka menu "Pengaturan Laporan" di sidebar Operasional.',
                            'Perbarui Nama & NIP Kepala Kantor, PPK, Bendahara, serta teks kop surat instansi, lalu klik Simpan.',
                        ],
                    ],
                    [
                        'badge' => 'Kelola Template',
                        'color' => 'emerald',
                        'title' => 'Unggah & Kelola Template Laporan Word (.docx)',
                        'steps' => [
                            'Buka menu "Template Laporan" untuk melihat daftar variabel placeholder (`${nama_pegawai}`, `${no_surat_tugas}`, dll.).',
                            'Unggah file `.docx` template baru atau aktifkan template yang diinginkan.',
                        ],
                    ],
                    [
                        'badge' => 'Audit & Akses',
                        'color' => 'blue',
                        'title' => 'Alur Persetujuan, Role & Audit Log',
                        'steps' => [
                            'Buka "Alur Persetujuan" untuk mengatur urutan tahapan verifikasi dokumen.',
                            'Buka "Audit Log" untuk melacak siapa yang menambah, mengubah, atau menghapus data beserta waktu dan detail perubahannya.',
                        ],
                    ],
                ],
                'steps' => [
                    'Buka menu "Pengaturan Laporan" untuk memperbarui nama Kepala BPS, PPK, Bendahara, dan informasi kop surat.',
                    'Buka menu "Template Laporan" bila ingin mengunggah atau memperbarui format template dokumen Word.',
                    'Buka menu "Alur Persetujuan", "Role & Permission", atau "Audit Log" untuk manajemen tata kelola keamanan sistem.',
                ],
                'tips' => [
                    'Perubahan nama/NIP pejabat pada Pengaturan Laporan akan otomatis diterapkan pada seluruh cetakan SPPD, Kwitansi, dan Laporan Kegiatan.',
                ],
            ],
        ];
    }

    /**
     * Ambil daftar panduan fitur yang sudah disesuaikan khusus dengan role pengguna yang sedang login.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function panduanUntukRole(?\App\Models\User $user = null): array
    {
        $user ??= auth()->user();
        $semua = self::semuaPanduan();

        if (! $user) {
            return $semua;
        }

        $roleLabel = $user->role?->label() ?? 'Pegawai';

        // 1. Jika login sebagai PEGAWAI: hanya tampilkan fitur yang ada di menu Pegawai & sesuaikan isinya
        if ($user->hasRole(Role::Pegawai)) {
            $keysPegawai = ['dashboard', 'kalender', 'agenda', 'sppd', 'pengeluaran', 'spj', 'cuti'];
            $hasil = [];

            foreach ($keysPegawai as $k) {
                if (! isset($semua[$k])) {
                    continue;
                }
                $item = $semua[$k];
                $item['roles'] = [$roleLabel];

                if ($k === 'kalender') {
                    $item['title'] = 'Kalender Saya';
                    $item['summary'] = 'Menampilkan jadwal kegiatan pribadi, perjalanan dinas, dan tanggal cuti Anda dalam tampilan kalender interaktif.';
                } elseif ($k === 'agenda') {
                    $item['title'] = 'Agenda Saya & Surat Tugas';
                    $item['summary'] = 'Mencatat jadwal tugas lapangan/dinas Anda, mengambil Nomor Surat Tugas dari Google Sheet atau ketik cepat, serta mengisi Laporan Kegiatan & Dokumentasi.';
                } elseif ($k === 'sppd') {
                    $item['title'] = 'SPPD Saya';
                    $item['summary'] = 'Membuat dokumen SPPD dari Agenda Anda, melengkapi rincian biaya perjalanan dinas, mengajukan verifikasi, dan mengunduh cetakan Word/PDF.';
                } elseif ($k === 'pengeluaran') {
                    $item['title'] = 'Pengeluaran Riil & Kwitansi Saya';
                    $item['summary'] = 'Mencatat nota biaya riil selama perjalanan dinas (otomatis berstatus Diajukan untuk diverifikasi Admin/Pimpinan) serta membuat dan mencetak Kwitansi SPPD.';
                    $item['crud_guides'] = array_values(array_filter(
                        $item['crud_guides'],
                        fn (array $g) => $g['badge'] !== 'Verifikasi (Admin/Pimpinan)'
                    ));
                } elseif ($k === 'cuti') {
                    $item['title'] = 'Cuti Saya';
                    $item['subtitle'] = 'Pemantauan jadwal dan riwayat cuti pribadi yang terhubung dengan proteksi bentrok agenda.';
                    $item['summary'] = 'Menampilkan daftar jadwal cuti pribadi Anda yang tercatat di sistem agar tidak terjadi bentrok saat membuat Agenda perjalanan dinas.';
                    $item['crud_guides'] = [
                        [
                            'badge' => 'Lihat & Filter (Read)',
                            'color' => 'blue',
                            'title' => 'Cara Melihat & Memfilter Jadwal Cuti Saya',
                            'steps' => [
                                'Buka menu "Cuti Saya" pada sidebar kiri.',
                                'Gunakan filter Tahun, Bulan, atau Jenis Cuti untuk melihat jadwal dan riwayat cuti Anda.',
                                'Tanggal cuti yang tercatat otomatis memproteksi akun Anda dari bentrok jadwal saat membuat Agenda.',
                            ],
                        ],
                    ];
                }

                $hasil[$k] = $item;
            }

            return $hasil;
        }

        // 2. Jika login sebagai PIMPINAN: hanya tampilkan fitur yang ada di menu Pimpinan & sesuaikan isinya
        if ($user->hasRole(Role::Pimpinan)) {
            $keysPimpinan = ['dashboard', 'persetujuan', 'sppd', 'pengeluaran', 'spj'];
            $hasil = [];

            foreach ($keysPimpinan as $k) {
                if (! isset($semua[$k])) {
                    continue;
                }
                $item = $semua[$k];
                $item['roles'] = [$roleLabel];

                if ($k === 'dashboard') {
                    $item['title'] = 'Dashboard Panel Pimpinan';
                    $item['summary'] = 'Menampilkan ringkasan eksekutif antrean persetujuan dokumen SPPD, realisasi pengeluaran riil, dan aktivitas penugasan pegawai.';
                } elseif ($k === 'sppd') {
                    $item['title'] = 'Daftar SPPD & Persetujuan';
                    $item['subtitle'] = 'Pemeriksaan rincian SPPD pegawai, keputusan persetujuan/revisi/tolak, dan unduh dokumen.';
                    $item['summary'] = 'Melihat daftar seluruh SPPD pegawai, memeriksa rincian rute dan anggaran biaya, serta memberikan persetujuan pada kartu Tindakan Dokumen.';
                } elseif ($k === 'pengeluaran') {
                    $item['title'] = 'Verifikasi Pengeluaran Riil';
                    $item['subtitle'] = 'Pemeriksaan bukti fisik nota perjalanan dinas pegawai serta keputusan Setujui / Revisi / Tolak.';
                    $item['summary'] = 'Memeriksa kesesuaian nominal pengeluaran riil dan lampiran nota pegawai melalui menu Verifikasi Pengeluaran maupun halaman detail SPPD.';
                }

                $hasil[$k] = $item;
            }

            return $hasil;
        }

        // 3. Jika login sebagai ADMINISTRATOR: tampilkan seluruh fitur Administrator
        $hasilAdmin = [];
        foreach ($semua as $k => $item) {
            if (in_array('Administrator', $item['roles'], true)) {
                $item['roles'] = ['Administrator'];
                $hasilAdmin[$k] = $item;
            }
        }

        return $hasilAdmin;
    }

    /**
     * Ambil alur kerja utama (Flowchart End-to-End) khusus sesuai role pengguna yang sedang login.
     *
     * @return array<int, array<string, string>>
     */
    public static function alurUntukRole(?\App\Models\User $user = null): array
    {
        $user ??= auth()->user();

        if ($user && $user->hasRole(Role::Pegawai)) {
            return [
                [
                    'no' => '01',
                    'title' => 'Cek Kalender & Cuti Saya',
                    'actor' => 'Pegawai',
                    'desc' => 'Memeriksa jadwal pribadi di menu Kalender Saya dan Cuti Saya agar tidak ada jadwal yang bertabrakan.',
                    'color' => 'from-slate-700 to-slate-900',
                ],
                [
                    'no' => '02',
                    'title' => 'Buat Agenda & No. Surat Tugas',
                    'actor' => 'Pegawai',
                    'desc' => 'Membuat Agenda Saya dan memilih Nomor Surat Tugas dari Google Sheet "Surat Tugas ok" atau ketik cepat.',
                    'color' => 'from-brand-600 to-brand-800',
                ],
                [
                    'no' => '03',
                    'title' => 'Buat & Ajukan SPPD Saya',
                    'actor' => 'Pegawai',
                    'desc' => 'Membuat SPPD dari Agenda, mengisi rincian komponen biaya, lalu mengajukan SPPD untuk diverifikasi.',
                    'color' => 'from-indigo-600 to-indigo-800',
                ],
                [
                    'no' => '04',
                    'title' => 'Isi Laporan & Dokumentasi',
                    'actor' => 'Pegawai',
                    'desc' => 'Mengunggah foto dokumentasi lapangan, mengisi laporan kegiatan, dan mengunduh Laporan Kegiatan / Translok.',
                    'color' => 'from-emerald-600 to-emerald-800',
                ],
                [
                    'no' => '05',
                    'title' => 'Input Pengeluaran, Kwitansi & Tracking SPJ',
                    'actor' => 'Pegawai',
                    'desc' => 'Mencatat nota Pengeluaran Riil (otomatis Diajukan), mencetak Kwitansi, dan memantau pencairan di Tracking SPJ.',
                    'color' => 'from-amber-600 to-orange-700',
                ],
            ];
        }

        if ($user && $user->hasRole(Role::Pimpinan)) {
            return [
                [
                    'no' => '01',
                    'title' => 'Pantau Dashboard Pimpinan',
                    'actor' => 'Pimpinan',
                    'desc' => 'Melihat ringkasan dokumen SPPD dan pengeluaran riil yang sedang menunggu persetujuan.',
                    'color' => 'from-slate-700 to-slate-900',
                ],
                [
                    'no' => '02',
                    'title' => 'Tinjau Antrean Persetujuan',
                    'actor' => 'Pimpinan',
                    'desc' => 'Membuka menu Persetujuan atau Daftar SPPD untuk memeriksa dasar Surat Tugas, rute, dan pagu anggaran.',
                    'color' => 'from-brand-600 to-brand-800',
                ],
                [
                    'no' => '03',
                    'title' => 'Keputusan SPPD & Tanda Tangan',
                    'actor' => 'Pimpinan',
                    'desc' => 'Menyetujui, meminta revisi, atau menolak SPPD pada kartu Tindakan Dokumen serta membubuhkan Tanda Tangan Digital.',
                    'color' => 'from-indigo-600 to-indigo-800',
                ],
                [
                    'no' => '04',
                    'title' => 'Verifikasi Pengeluaran Riil',
                    'actor' => 'Pimpinan',
                    'desc' => 'Memeriksa bukti fisik nota perjalanan dinas pegawai di menu Verifikasi Pengeluaran dan klik Setujui / Revisi.',
                    'color' => 'from-emerald-600 to-emerald-800',
                ],
                [
                    'no' => '05',
                    'title' => 'Pantau Tracking SPJ',
                    'actor' => 'Pimpinan',
                    'desc' => 'Membuka menu Tracking SPJ (PASTI SPJ) untuk memantau progres pencairan berkas pertanggungjawaban.',
                    'color' => 'from-amber-600 to-orange-700',
                ],
            ];
        }

        return self::alurUtamaAplikasi();
    }

    /**
     * Alur besar (End-to-End Workflow) aplikasi SIAP-BPS dari awal sampai akhir.
     *
     * @return array<int, array<string, string>>
     */
    public static function alurUtama(): array
    {
        return self::alurUtamaAplikasi();
    }

    /**
     * Alur besar (End-to-End Workflow) aplikasi SIAP-BPS dari awal sampai akhir.
     *
     * @return array<int, array<string, string>>
     */
    public static function alurUtamaAplikasi(): array
    {
        return [
            [
                'no' => '01',
                'title' => 'Persiapan Master Data',
                'actor' => 'Administrator',
                'desc' => 'Menyiapkan data Pegawai, Tim Kerja, Kegiatan (warna kalender), Kecamatan tujuan, dan Pejabat Penandatangan.',
                'color' => 'from-slate-700 to-slate-900',
            ],
            [
                'no' => '02',
                'title' => 'Penjadwalan Agenda & No. Surat Tugas',
                'actor' => 'Admin / Pegawai',
                'desc' => 'Membuat Agenda kegiatan, memilih Nomor Surat Tugas terbaru dari Google Sheet "Surat Tugas ok" (atau ketik format cepat), dan validasi bebas bentrok.',
                'color' => 'from-brand-600 to-brand-800',
            ],
            [
                'no' => '03',
                'title' => 'Penerbitan SPPD & Cetak Surat Tugas',
                'actor' => 'Admin / Pegawai / Pimpinan',
                'desc' => 'Membuat SPPD dari Agenda beserta rincian biaya (otomatis Disetujui jika dibuat Admin, atau melalui verifikasi jika oleh Pegawai) & unduh Word/PDF.',
                'color' => 'from-indigo-600 to-indigo-800',
            ],
            [
                'no' => '04',
                'title' => 'Pelaksanaan, Dokumentasi & Laporan',
                'actor' => 'Pegawai / Admin',
                'desc' => 'Melaksanakan tugas perjalanan dinas, mengunggah foto dokumentasi, mengisi laporan kegiatan, dan mengunduh Laporan Kegiatan / Translok.',
                'color' => 'from-emerald-600 to-emerald-800',
            ],
            [
                'no' => '05',
                'title' => 'Pengeluaran Riil, Kwitansi & Tracking SPJ',
                'actor' => 'Pegawai / Admin / Pimpinan',
                'desc' => 'Mencatat nota Pengeluaran Riil, verifikasi bukti oleh Admin/Pimpinan, mencetak Kwitansi resmi, hingga memantau pencairan di aplikasi Tracking SPJ (PASTI SPJ).',
                'color' => 'from-amber-600 to-orange-700',
            ],
        ];
    }

    /**
     * Deteksi otomatis panduan & flowchart SPESIFIK sesuai halaman/kondisi tempat pengguna sedang berada.
     *
     * @return array<string, mixed>
     */
    public static function untukHalamanSaatIni(?string $routeName = null, ?string $title = null, ?string $eyebrow = null): array
    {
        $user = auth()->user();
        $isAdmin = $user && ($user->isAdmin() || $user->isSuperAdmin());
        $isPimpinan = $user && $user->hasRole(Role::Pimpinan);
        $roleLabel = $user?->role?->label() ?? 'Pengguna';

        $route = strtolower((string) ($routeName ?? request()->route()?->getName() ?? ''));
        $breadcrumb = trim('Dashboard / ' . ($eyebrow ?: ($title ?: 'Halaman Aktif')));

        $panduanHalaman = self::panduanSpesifikHalaman($route, (string) $title, (string) $eyebrow, $isAdmin, $isPimpinan, $roleLabel);
        $panduanHalaman['current_location'] = $breadcrumb;
        $panduanHalaman['current_role'] = $roleLabel;

        return $panduanHalaman;
    }

    /**
     * Bangun panduan & flowchart kontekstual untuk route dan kondisi role saat ini.
     *
     * @return array<string, mixed>
     */
    private static function panduanSpesifikHalaman(
        string $route,
        string $title,
        string $eyebrow,
        bool $isAdmin,
        bool $isPimpinan,
        string $roleLabel,
    ): array {
        // =========================================================================
        // 1. PENGELUARAN RIIL (TAMBAH / EDIT / DAFTAR / VERIFIKASI)
        // =========================================================================
        if ($route === 'sppd.pengeluaran.create') {
            return [
                'key' => 'pengeluaran',
                'title' => 'Tambah Pengeluaran Riil Baru',
                'subtitle' => 'Panduan pengisian formulir pencatatan biaya riil & unggah bukti nota pada SPPD ini.',
                'category' => 'SPPD / Pengeluaran Riil / Baru',
                'roles' => [$roleLabel],
                'condition_note' => $isAdmin
                    ? 'Anda login sebagai Administrator: pengeluaran riil yang Anda simpan di halaman ini akan langsung berstatus "Diverifikasi (Disetujui)" secara otomatis.'
                    : 'Anda login sebagai Pegawai: pengeluaran riil yang Anda simpan di halaman ini akan otomatis berstatus "Diajukan (Menunggu Verifikasi)" agar langsung diperiksa oleh Administrator / Pimpinan.',
                'summary' => 'Formulir ini digunakan untuk mencatat item biaya aktual yang dikeluarkan selama perjalanan dinas (Transport, Penginapan, Uang Harian, Representasi, atau Lainnya) beserta lampiran file nota/bukti bayar.',
                'flow' => [
                    ['step' => '1', 'title' => 'Pilih Tanggal & Jenis', 'desc' => 'Isi Tanggal Pengeluaran (sesuai masa perjalanan SPPD) dan pilih Jenis Pengeluaran.'],
                    ['step' => '2', 'title' => 'Isi Uraian & Nominal', 'desc' => 'Tuliskan rincian pengeluaran secara jelas, masukkan Nominal (Rp), dan lokasi pembayaran.'],
                    ['step' => '3', 'title' => 'Unggah Bukti Nota', 'desc' => 'Lampirkan foto/scan nota atau tiket (JPG, PNG, atau PDF, maksimal 5 file @ 5MB).'],
                    [
                        'step' => '4',
                        'title' => $isAdmin ? 'Simpan (Auto-Diverifikasi)' : 'Simpan & Masuk Antrean',
                        'desc' => $isAdmin
                            ? 'Klik "Simpan Pengeluaran". Data langsung sah dan masuk ke total realisasi terverifikasi.'
                            : 'Klik "Simpan Pengeluaran". Data otomatis masuk ke antrean Verifikasi Pengeluaran.',
                    ],
                ],
                'steps' => [
                    'Periksa informasi kotak ringkasan SPPD di bagian atas form (Nomor Surat Tugas, nama pegawai, tujuan, dan estimasi pagu biaya).',
                    'Pilih "Tanggal Pengeluaran" sesuai tanggal transaksi pada bukti nota dan pilih "Jenis Pengeluaran" (Transport, Penginapan, Uang Harian, dll.).',
                    'Ketik "Uraian / Keterangan Pengeluaran" dengan spesifik (misal: Tiket travel Cirebon–Bandung PP) serta isi "Nominal (Rp)".',
                    'Klik area "Unggah Bukti Nota / Kuitansi Fisik" untuk memilih hingga 5 berkas bukti (JPG/PNG/PDF).',
                    $isAdmin
                        ? 'Klik tombol "Simpan Pengeluaran". Karena Anda adalah Administrator, item ini langsung berstatus Diverifikasi.'
                        : 'Klik tombol "Simpan Pengeluaran". Item ini akan langsung berstatus Diajukan untuk diperiksa oleh Administrator/Pimpinan.',
                ],
                'tips' => [
                    'Pastikan total akumulasi pengeluaran riil tidak melebihi pagu biaya SPPD kecuali ada justifikasi resmi.',
                    'Anda dapat mengunggah beberapa foto nota sekaligus untuk satu item pengeluaran.',
                ],
            ];
        }

        if ($route === 'sppd.pengeluaran.edit') {
            return [
                'key' => 'pengeluaran',
                'title' => 'Ubah Pengeluaran Riil & Perbaikan Bukti',
                'subtitle' => 'Panduan memperbarui nominal, uraian, atau menambah/menghapus berkas bukti pengeluaran.',
                'category' => 'SPPD / Pengeluaran Riil / Ubah',
                'roles' => [$roleLabel],
                'condition_note' => $isAdmin
                    ? 'Anda login sebagai Administrator: Anda dapat mengubah item pengeluaran kapan saja dan menjaga status verifikasinya.'
                    : 'Anda login sebagai Pegawai: setelah Anda menyimpan perbaikan pada item yang berstatus Revisi/Ditolak, statusnya otomatis kembali menjadi "Diajukan (Menunggu Verifikasi)".',
                'summary' => 'Halaman ini digunakan untuk mengoreksi data pengeluaran riil atau menindaklanjuti catatan revisi dari verifikator dengan memperbaiki nominal/uraian dan melampirkan bukti nota tambahan.',
                'flow' => [
                    ['step' => '1', 'title' => 'Baca Catatan Revisi', 'desc' => 'Periksa alasan revisi dari verifikator (jika item dikembalikan untuk revisi).'],
                    ['step' => '2', 'title' => 'Perbarui Data', 'desc' => 'Koreksi tanggal, jenis pengeluaran, uraian, lokasi, atau nominal biaya riil.'],
                    ['step' => '3', 'title' => 'Kelola File Bukti', 'desc' => 'Hapus bukti yang salah atau unggah file nota tambahan di bagian bawah form.'],
                    ['step' => '4', 'title' => 'Simpan Perubahan', 'desc' => 'Klik "Simpan Perubahan" untuk memperbarui data dan mengajukan ulang secara otomatis.'],
                ],
                'steps' => [
                    'Periksa bagian "Berkas Bukti Saat Ini" untuk mengunduh atau menghapus file nota lama yang tidak sesuai.',
                    'Ubah isian Tanggal, Jenis Pengeluaran, Uraian, atau Nominal (Rp) sesuai koreksi yang diperlukan.',
                    'Jika ingin menambahkan nota baru, pilih file pada kolom "Tambah Berkas Bukti Baru".',
                    'Klik tombol "Simpan Perubahan" untuk menyimpan dan mengembalikan Anda ke halaman Daftar Pengeluaran Riil.',
                ],
                'tips' => [
                    'Menghapus berkas bukti lama menggunakan tombol "Hapus" di daftar berkas akan langsung menghapus file tersebut.',
                ],
            ];
        }

        if ($route === 'sppd.pengeluaran.index') {
            return [
                'key' => 'pengeluaran',
                'title' => 'Daftar Pengeluaran Riil & Kwitansi SPPD',
                'subtitle' => 'Rekonsiliasi pagu biaya SPPD dengan nota pengeluaran riil serta pengelolaan Kwitansi pembayaran.',
                'category' => 'SPPD / Pengeluaran Riil & Kwitansi',
                'roles' => [$roleLabel],
                'condition_note' => $isAdmin || $isPimpinan
                    ? "Anda login sebagai {$roleLabel}: Anda dapat langsung menekan tombol hijau \"Setujui\" (1-klik) atau \"Keputusan\" pada baris tabel untuk memverifikasi pengeluaran pegawai."
                    : 'Anda login sebagai Pegawai: Anda dapat menambah pengeluaran riil, membuat kwitansi, mengunduh berkas Word/PDF, serta memantau status verifikasi setiap nota.',
                'summary' => 'Halaman ini menampilkan perbandingan antara Estimasi Pagu SPPD dengan Total Pengeluaran Riil, daftar seluruh item pengeluaran beserta bukti fisiknya, serta daftar Kwitansi pembayaran SPPD.',
                'flow' => [
                    ['step' => '1', 'title' => 'Cek Ringkasan Pagu', 'desc' => 'Bandingkan Pagu Awal SPPD, Total Pengeluaran Riil, dan Selisih Realisasi pada 4 kartu KPI.'],
                    ['step' => '2', 'title' => 'Tambah / Verifikasi Item', 'desc' => 'Klik "Tambah Pengeluaran" untuk input nota, atau klik "Setujui" pada tabel (untuk Admin/Pimpinan).'],
                    ['step' => '3', 'title' => 'Buat Kwitansi SPPD', 'desc' => 'Klik "Buat Kuitansi" untuk menerbitkan tanda terima pembayaran perjalanan dinas.'],
                    ['step' => '4', 'title' => 'Unduh Berkas Resmi', 'desc' => 'Klik "Unduh Berkas" untuk mengunduh Daftar Pengeluaran Riil (Word/PDF/Excel) & Kwitansi.'],
                ],
                'steps' => [
                    'Perhatikan 4 kartu KPI di atas untuk memastikan Total Pengeluaran Riil masih terkendali di dalam batas Estimasi Biaya SPPD.',
                    'Pada tabel "Daftar Pengeluaran Riil", klik nama file di kolom Bukti Fisik untuk melihat/mengunduh lampiran nota.',
                    $isAdmin || $isPimpinan
                        ? 'Gunakan tombol "Setujui" di kolom Aksi untuk mengesahkan pengeluaran dengan cepat, atau tombol "Keputusan" jika ingin memberi catatan revisi/tolak.'
                        : 'Klik tombol "+ Tambah Pengeluaran" untuk mencatat pengeluaran baru, atau ikon pensil jika ada pengeluaran yang diminta revisi.',
                    'Gulir ke bagian "Berkas Kuitansi Pembayaran SPPD" di bawah untuk membuat, melihat pratinjau, atau mengunduh Kwitansi Word/PDF.',
                ],
                'tips' => [
                    'Jika total pengeluaran riil melebihi pagu SPPD, sistem akan menampilkan kartu peringatan merah "Over Budget" secara otomatis.',
                ],
            ];
        }

        if ($route === 'pimpinan.pengeluaran.verifikasi' || $route === 'panel.pengeluaran.verifikasi') {
            return [
                'key' => 'pengeluaran',
                'title' => 'Panel Verifikasi Pengeluaran Riil',
                'subtitle' => 'Antrean terpusat pemeriksaan nota pengeluaran riil seluruh pegawai untuk Administrator & Pimpinan.',
                'category' => 'Operasional / Verifikasi Pengeluaran',
                'roles' => [$roleLabel],
                'condition_note' => "Anda sedang mengakses Panel Verifikasi sebagai {$roleLabel}: Anda memiliki wewenang penuh untuk menyetujui (1-klik), meminta revisi, atau menolak pengeluaran riil pegawai.",
                'summary' => 'Halaman ini mengumpulkan seluruh item pengeluaran riil dari semua SPPD agar Administrator dan Pimpinan dapat memeriksa bukti nota dan memberikan keputusan verifikasi dengan cepat.',
                'flow' => [
                    ['step' => '1', 'title' => 'Filter Antrean', 'desc' => 'Klik tab "Diajukan" atau saring menurut Pegawai Pelaksana dan Jenis Pengeluaran.'],
                    ['step' => '2', 'title' => 'Periksa Bukti Nota', 'desc' => 'Klik tautan file pada kolom "Bukti Nota" untuk memeriksa keabsahan nominal dan tanggal.'],
                    ['step' => '3', 'title' => 'Klik Setujui / Keputusan', 'desc' => 'Klik tombol hijau "Setujui" untuk pengesahan cepat, atau "Keputusan" untuk memberi catatan revisi/tolak.'],
                ],
                'steps' => [
                    'Lihat kartu "Menunggu Verifikasi" di bagian atas untuk mengetahui jumlah item pengeluaran yang perlu diperiksa.',
                    'Gunakan tab status ("Diajukan", "Diverifikasi", "Perlu Revisi", "Ditolak") dan filter dropdown Pegawai / Jenis Pengeluaran untuk menyaring daftar.',
                    'Periksa kecocokan antara Uraian, Nominal, dan berkas pada kolom "Bukti Nota".',
                    'Klik tombol "Setujui" untuk langsung mengesahkan pengeluaran tanpa berpindah halaman, atau klik "Keputusan" bila ingin memilih Revisi/Tolak beserta catatan verifikator.',
                ],
                'tips' => [
                    'Setelah Anda menekan tombol Setujui atau Simpan Keputusan, Anda akan tetap berada di halaman ini sehingga dapat memverifikasi baris berikutnya dengan cepat.',
                ],
            ];
        }

        // =========================================================================
        // 2. KUITANSI PEMBAYARAN SPPD (TAMBAH / EDIT / DETAIL)
        // =========================================================================
        if ($route === 'sppd.kuitansi.create' || $route === 'sppd.kuitansi.edit') {
            $isEdit = $route === 'sppd.kuitansi.edit';

            return [
                'key' => 'pengeluaran',
                'title' => $isEdit ? 'Ubah Kwitansi Pembayaran SPPD' : 'Buat Kwitansi Pembayaran SPPD Baru',
                'subtitle' => 'Formulir penerbitan tanda terima pembayaran biaya perjalanan dinas resmi BPS.',
                'category' => $isEdit ? 'SPPD / Kuitansi / Ubah' : 'SPPD / Kuitansi / Baru',
                'roles' => [$roleLabel],
                'condition_note' => "Anda sedang berada di form " . ($isEdit ? 'perubahan' : 'pembuatan') . " Kwitansi untuk SPPD terkait sebagai {$roleLabel}.",
                'summary' => 'Digunakan untuk membuat dokumen Kwitansi pembayaran perjalanan dinas yang otomatis mengonversi angka nominal menjadi kalimat terbilang Bahasa Indonesia dan siap dicetak ke Word/PDF.',
                'flow' => [
                    ['step' => '1', 'title' => 'Cek Referensi Biaya', 'desc' => 'Lihat kartu referensi Pagu SPPD, Pengeluaran Diverifikasi, dan Total Riil di atas form.'],
                    ['step' => '2', 'title' => 'Isi Nomor & Tanggal', 'desc' => 'Masukkan Nomor Kwitansi (opsional/sesuai penomoran keuangan) dan Tanggal Kwitansi.'],
                    ['step' => '3', 'title' => 'Isi Nominal & Penerima', 'desc' => 'Masukkan Nominal (Rp) dan Nama Penerima; kalimat Terbilang dapat diisi atau dibuat otomatis.'],
                    ['step' => '4', 'title' => 'Simpan & Cetak', 'desc' => 'Simpan kwitansi lalu unduh cetakan Word (.docx) atau PDF (.pdf).'],
                ],
                'steps' => [
                    'Perhatikan 3 kotak referensi biaya di atas form (Pagu SPPD, Pengeluaran Diverifikasi, dan Total Pengeluaran Riil) sebagai acuan nominal kwitansi.',
                    'Isi "Tanggal Kuitansi", "Nama Penerima Pembayaran", dan "Nominal Pembayaran (Rp)".',
                    'Kosongkan kolom "Terbilang" jika ingin sistem menghasilkan kalimat terbilang Rupiah secara otomatis saat disimpan.',
                    'Lengkapi "Untuk Pembayaran / Keterangan" lalu klik tombol simpan.',
                ],
                'tips' => [
                    'Jika kolom Terbilang dikosongkan, sistem otomatis mengisi kalimat terbilang sesuai angka Nominal yang Anda masukkan.',
                ],
            ];
        }

        if ($route === 'sppd.kuitansi.show') {
            return [
                'key' => 'pengeluaran',
                'title' => 'Detail & Pratinjau Kwitansi SPPD',
                'subtitle' => 'Pratinjau lembar Kwitansi pembayaran perjalanan dinas, tanda tangan digital, dan unduh dokumen.',
                'category' => 'SPPD / Kuitansi / Detail',
                'roles' => [$roleLabel],
                'condition_note' => "Anda sedang melihat pratinjau Kwitansi sebagai {$roleLabel}. Anda dapat langsung mengunduh file Word (.docx) atau PDF (.pdf).",
                'summary' => 'Menampilkan pratinjau lembar Kwitansi resmi lengkap dengan rincian penerima, nominal, terbilang, pejabat penandatangan (PPK & Bendahara), serta fitur Tanda Tangan Digital.',
                'flow' => [
                    ['step' => '1', 'title' => 'Periksa Pratinjau', 'desc' => 'Pastikan nomor kwitansi, nama penerima, nominal, dan keterangan pembayaran sudah tepat.'],
                    ['step' => '2', 'title' => 'Tanda Tangan Digital', 'desc' => 'Bubuhkan tanda tangan digital pada kartu Tanda Tangan Digital bila diperlukan.'],
                    ['step' => '3', 'title' => 'Unduh Word / PDF', 'desc' => 'Klik tombol "Unduh Word" atau "Unduh PDF" di kanan atas untuk mencetak kwitansi.'],
                ],
                'steps' => [
                    'Tinjau tampilan lembar Kwitansi pada kartu utama di layar.',
                    'Jika ada data yang perlu diperbaiki, klik tombol "Ubah" di pojok kanan atas.',
                    'Klik tombol "Unduh Word" (.docx) atau "Unduh PDF" (.pdf) untuk mengunduh berkas kwitansi siap cetak.',
                ],
                'tips' => [
                    'Nama PPK dan Bendahara pada cetakan Kwitansi mengikuti konfigurasi pada menu Pengaturan Laporan.',
                ],
            ];
        }

        // =========================================================================
        // 3. SPPD (TAMBAH / EDIT / DETAIL / DAFTAR)
        // =========================================================================
        if ($route === 'sppd.create' || $route === 'sppd.edit') {
            $isEdit = $route === 'sppd.edit';

            return [
                'key' => 'sppd',
                'title' => $isEdit ? 'Ubah Dokumen SPPD & Rincian Biaya' : 'Buat Dokumen SPPD Baru',
                'subtitle' => 'Formulir pengisian Surat Perintah Perjalanan Dinas dan kalkulasi komponen biaya.',
                'category' => $isEdit ? 'Perjalanan Dinas / SPPD / Ubah' : 'Perjalanan Dinas / SPPD / Baru',
                'roles' => [$roleLabel],
                'condition_note' => $isAdmin
                    ? 'Anda login sebagai Administrator: SPPD yang Anda buat akan langsung berstatus "Disetujui" tanpa perlu diajukan lagi.'
                    : 'Anda login sebagai Pegawai: setelah menyimpan SPPD baru, Anda dapat mengajukannya ke tahap verifikasi dari halaman Detail SPPD.',
                'summary' => 'Formulir ini menghubungkan Agenda perjalanan dinas menjadi dokumen SPPD resmi, mengambil Nomor Surat Tugas secara otomatis, dan menghitung total pagu anggaran dari komponen biaya yang diinput.',
                'flow' => [
                    ['step' => '1', 'title' => 'Pilih Agenda Dasar', 'desc' => 'Pilih Agenda Kegiatan; Nomor Surat Tugas, Pegawai, Tujuan, dan Tanggal terisi otomatis.'],
                    ['step' => '2', 'title' => 'Lengkapi Rute & Angkutan', 'desc' => 'Periksa Kota Asal, Kota Tujuan, Pejabat Pemberi Tugas, Alat Angkut, dan Tingkat Biaya.'],
                    ['step' => '3', 'title' => 'Input Komponen Biaya', 'desc' => 'Tambahkan baris biaya (Uang Harian, Transport, Penginapan, dll.) beserta Volume dan Tarif.'],
                    [
                        'step' => '4',
                        'title' => $isAdmin ? 'Simpan (Langsung Disetujui)' : 'Simpan Draft SPPD',
                        'desc' => $isAdmin
                            ? 'Klik Simpan SPPD; dokumen langsung Disetujui dan siap diunduh Word/PDF.'
                            : 'Klik Simpan SPPD; lanjutkan dengan menekan tombol Ajukan pada halaman detail.',
                    ],
                ],
                'steps' => [
                    'Pilih "Agenda Kegiatan" di bagian atas; data Nomor Surat Tugas, Pegawai Pelaksana, Kota Tujuan, dan Tanggal akan otomatis tersinkronisasi.',
                    'Pilih Pejabat Pemberi Tugas, Alat Angkut yang digunakan, Tingkat Biaya, dan Maksud Perjalanan Dinas.',
                    'Pada bagian "Rincian Komponen Biaya", klik "+ Tambah Baris Biaya" untuk memasukkan komponen anggaran (Volume × Tarif Satuan dihitung otomatis).',
                    'Klik tombol Simpan di bagian bawah formulir.',
                ],
                'tips' => [
                    'Nomor Surat Tugas bersifat unik untuk setiap SPPD dan langsung digunakan pada cetakan template dokumen SPPD.',
                ],
            ];
        }

        if ($route === 'sppd.show') {
            return [
                'key' => 'sppd',
                'title' => 'Detail SPPD, Verifikasi & Unduh Dokumen',
                'subtitle' => 'Halaman rincian pelaksanaan SPPD, tindakan persetujuan, dan akses ke Pengeluaran Riil & Kwitansi.',
                'category' => 'Perjalanan Dinas / SPPD / Detail',
                'roles' => [$roleLabel],
                'condition_note' => $isAdmin || $isPimpinan
                    ? "Anda login sebagai {$roleLabel}: gunakan kartu \"Tindakan Dokumen\" di sebelah kanan untuk menyetujui, meminta revisi, atau menolak SPPD ini."
                    : 'Anda login sebagai Pegawai: Anda dapat mengajukan SPPD (jika masih Draft/Revisi), mengunduh dokumen Word/PDF, serta mencatat Pengeluaran Riil & Kwitansi.',
                'summary' => 'Menampilkan informasi lengkap SPPD, tabel pagu anggaran, ringkasan realisasi pengeluaran riil, kartu Tindakan Dokumen (workflow persetujuan), serta tombol unduh cetakan SPPD.',
                'flow' => [
                    ['step' => '1', 'title' => 'Periksa Data & Pagu', 'desc' => 'Tinjau identitas pelaksana, rute, tanggal, serta tabel Rincian Anggaran & Pagu Biaya.'],
                    ['step' => '2', 'title' => 'Tindakan Persetujuan', 'desc' => 'Pada kartu kanan "Tindakan Dokumen", lakukan Pengajuan (Pegawai) atau Persetujuan (Admin/Pimpinan).'],
                    ['step' => '3', 'title' => 'Unduh Cetakan SPPD', 'desc' => 'Klik dropdown "Unduh Dokumen" di kanan atas untuk mengunduh format Word (.docx) atau PDF (.pdf).'],
                    ['step' => '4', 'title' => 'Input Pengeluaran Riil', 'desc' => 'Klik tombol "Pengeluaran Riil & Kuitansi" untuk mencatat nota biaya riil dan membuat kwitansi.'],
                ],
                'steps' => [
                    'Gunakan tombol "Unduh Dokumen" di pojok kanan atas untuk mencetak SPPD dalam format Word (.docx) atau PDF (.pdf).',
                    'Lihat kartu "Tindakan Dokumen" di kolom sebelah kanan untuk memproses status persetujuan SPPD.',
                    'Klik tombol "Pengeluaran Riil & Kuitansi" di bagian atas (atau "Kelola Pengeluaran Riil" di tengah halaman) untuk menginput nota pengeluaran dan kwitansi.',
                ],
                'tips' => [
                    'Cetakan Word dan PDF SPPD otomatis menggunakan Nomor Surat Tugas yang tertera pada header SPPD.',
                ],
            ];
        }

        if ($route === 'sppd.index') {
            return [
                'key' => 'sppd',
                'title' => 'Daftar Surat Perintah Perjalanan Dinas (SPPD)',
                'subtitle' => 'Pencarian, pemantauan status persetujuan, ekspor Excel, dan pembuatan SPPD baru.',
                'category' => 'Perjalanan Dinas / Daftar SPPD',
                'roles' => [$roleLabel],
                'condition_note' => "Anda sedang melihat daftar SPPD sebagai {$roleLabel}.",
                'summary' => 'Menampilkan daftar seluruh dokumen SPPD beserta status persetujuannya, nilai pagu biaya, rute perjalanan, dan akses cepat menuju halaman detail maupun pengeluaran riil.',
                'flow' => [
                    ['step' => '1', 'title' => 'Filter & Cari SPPD', 'desc' => 'Saring daftar SPPD berdasarkan status persetujuan, pegawai, atau kata kunci Nomor Surat Tugas.'],
                    ['step' => '2', 'title' => 'Buat SPPD Baru', 'desc' => 'Klik tombol "Buat SPPD" di kanan atas untuk menerbitkan SPPD dari agenda kegiatan.'],
                    ['step' => '3', 'title' => 'Buka Detail / Export', 'desc' => 'Klik baris SPPD untuk melihat detail/cetak dokumen, atau klik "Export Excel" untuk mengunduh rekap.'],
                ],
                'steps' => [
                    'Gunakan kolom pencarian dan filter status di bagian atas tabel untuk menemukan dokumen SPPD.',
                    'Klik tombol "Buat SPPD" untuk menambahkan dokumen perjalanan dinas baru.',
                    'Klik tombol aksi pada baris tabel untuk membuka Detail SPPD, mengubah data, atau mengunduh cetakan.',
                ],
                'tips' => [
                    'Anda juga dapat membuat SPPD langsung dari halaman Detail Agenda setelah agenda kegiatan disimpan.',
                ],
            ];
        }

        // =========================================================================
        // 4. AGENDA (TAMBAH / EDIT / DETAIL / DAFTAR)
        // =========================================================================
        if (in_array($route, ['admin.agenda.create', 'agenda.create'], true)) {
            return [
                'key' => 'agenda',
                'title' => 'Tambah Agenda Kegiatan Baru',
                'subtitle' => 'Panduan penjadwalan tugas pegawai & pengisian Nomor Surat Tugas (Google Sheet / Manual Cepat).',
                'category' => 'Agenda / Tambah Baru',
                'roles' => [$roleLabel],
                'condition_note' => "Anda sedang membuat Agenda baru sebagai {$roleLabel}. Sistem akan otomatis memeriksa bentrok jadwal dan cuti pegawai.",
                'summary' => 'Formulir untuk menjadwalkan kegiatan/perjalanan dinas pegawai, mengambil Nomor Surat Tugas dari Google Sheet "Surat Tugas ok" atau mengetik manual dengan template cepat, serta menentukan lokasi dan tanggal pelaksanaan.',
                'flow' => [
                    ['step' => '1', 'title' => 'Pilih Pegawai & Kegiatan', 'desc' => 'Pilih Pegawai pelaksana (untuk Admin), Kegiatan, dan Jenis Kepentingan.'],
                    ['step' => '2', 'title' => 'Isi Nomor Surat Tugas', 'desc' => 'Klik "Pilih dari Sheet" untuk ambil dari Google Sheet, atau klik kolom input untuk ketik cepat B-.../32090/KP..../2026.'],
                    ['step' => '3', 'title' => 'Atur Lokasi & Tanggal', 'desc' => 'Pilih Tipe Tempat (Dalam Kabupaten/Kecamatan atau Luar Daerah) serta Tanggal Mulai & Selesai.'],
                    ['step' => '4', 'title' => 'Simpan Agenda', 'desc' => 'Klik Simpan Agenda; sistem memastikan tidak ada bentrok jadwal sebelum menyimpan.'],
                ],
                'steps' => [
                    'Pilih Pegawai, Kegiatan, dan Jenis Kepentingan pada bagian atas form.',
                    'Pada kolom "Nomor Surat Tugas": klik tombol "Pilih dari Sheet" untuk memilih nomor terbaru dari tab "Surat Tugas ok" di Google Spreadsheet, ATAU klik langsung di dalam kotak input untuk mengetik manual dengan template otomatis `B-/32090/KP./2026` (tekan tombol `/` atau `Tab` untuk melompat dari nomor urut ke kode KP).',
                    'Pilih Tipe Tempat (pilih Kecamatan & Desa/Kelurahan jika di dalam kabupaten, atau ketik nama lokasi jika luar daerah).',
                    'Tentukan Tanggal Mulai dan Tanggal Selesai, lalu klik "Simpan Agenda".',
                ],
                'tips' => [
                    'Saat mengetik manual Nomor Surat Tugas, cukup ketik angka setelah `B-`, lalu tekan `/` pada keyboard untuk langsung melompat ke bagian setelah `KP.`.',
                ],
            ];
        }

        if (in_array($route, ['admin.agenda.edit', 'agenda.edit'], true)) {
            return [
                'key' => 'agenda',
                'title' => 'Ubah Agenda & Pengisian Laporan Kegiatan',
                'subtitle' => 'Panduan memperbarui jadwal, Nomor Surat Tugas, ringkasan laporan pelaksanaan, dan dokumentasi.',
                'category' => 'Agenda / Ubah & Laporan',
                'roles' => [$roleLabel],
                'condition_note' => "Anda sedang mengedit data Agenda dan Laporan Kegiatan sebagai {$roleLabel}.",
                'summary' => 'Halaman ini digunakan untuk memperbarui rincian penugasan sekaligus mengisi Laporan Pelaksanaan Kegiatan (ringkasan hasil, permasalahan, solusi) dan mengunggah foto dokumentasi lapangan.',
                'flow' => [
                    ['step' => '1', 'title' => 'Perbarui Data Penugasan', 'desc' => 'Koreksi Nomor Surat Tugas, lokasi tujuan, atau rentang tanggal pelaksanaan bila diperlukan.'],
                    ['step' => '2', 'title' => 'Isi Laporan Pelaksanaan', 'desc' => 'Tuliskan rincian pelaksanaan kegiatan, permasalahan yang ditemui, dan solusi tindak lanjut.'],
                    ['step' => '3', 'title' => 'Unggah Dokumentasi', 'desc' => 'Lampirkan foto-foto dokumentasi kegiatan lapangan (JPG/PNG).'],
                    ['step' => '4', 'title' => 'Simpan & Cetak Laporan', 'desc' => 'Klik Simpan; setelah tersimpan Anda dapat mengunduh Laporan Kegiatan & Translok (Word/PDF).'],
                ],
                'steps' => [
                    'Periksa dan perbarui data dasar agenda (Nomor Surat Tugas, Tanggal, atau Lokasi Tujuan) jika ada perubahan.',
                    'Gulir ke bagian "Laporan Pelaksanaan Kegiatan" untuk mengisi hasil kegiatan lapangan.',
                    'Unggah foto bukti dokumentasi kegiatan pada area unggah dokumentasi.',
                    'Klik tombol Simpan di bagian bawah halaman.',
                ],
                'tips' => [
                    'Setelah laporan diisi dan disimpan, status agenda otomatis berubah menjadi "Laporan Sudah Diisi" dan siap dicetak ke Word/PDF.',
                ],
            ];
        }

        if (in_array($route, ['admin.agenda.show', 'agenda.show'], true)) {
            return [
                'key' => 'agenda',
                'title' => 'Detail Agenda, Dokumentasi & Unduh Laporan',
                'subtitle' => 'Pusat informasi pelaksanaan agenda, cetak Laporan Kegiatan / Paket Translok, dan penerbitan SPPD.',
                'category' => 'Agenda / Detail Kegiatan',
                'roles' => [$roleLabel],
                'condition_note' => "Anda sedang melihat rincian Agenda sebagai {$roleLabel}.",
                'summary' => 'Menampilkan rincian lengkap agenda kegiatan, isi laporan pelaksanaan, galeri foto dokumentasi lapangan, pintasan ke dokumen SPPD, serta menu unduhan Laporan Kegiatan dan Paket Translok (Hal. 4 Kwitansi) dalam format Word & PDF.',
                'flow' => [
                    ['step' => '1', 'title' => 'Cek Detail & Dokumentasi', 'desc' => 'Periksa jadwal, lokasi, laporan kegiatan, dan unggah foto dokumentasi langsung di halaman ini.'],
                    ['step' => '2', 'title' => 'Unduh Laporan / Translok', 'desc' => 'Klik tombol "Unduh Dokumen" untuk mengunduh Laporan Kegiatan atau Paket Translok (DOCX/PDF).'],
                    ['step' => '3', 'title' => 'Buat / Lihat SPPD', 'desc' => 'Klik tombol "Buat SPPD" (jika belum ada) atau "Lihat SPPD" untuk mengelola perjalanan dinas.'],
                ],
                'steps' => [
                    'Gunakan tombol dropdown "Unduh Dokumen" di kanan atas untuk mengunduh Laporan Kegiatan (Word/PDF) atau Paket Translok lengkap termasuk Kwitansi Halaman 4 (Word/PDF).',
                    'Klik tombol "Buat SPPD" di bagian atas (atau pada kartu SPPD di kolom kanan) untuk langsung menerbitkan SPPD dari agenda ini.',
                    'Pada bagian Dokumentasi di bawah, Anda juga dapat langsung mengunggah foto dokumentasi tambahan atau menghapus foto.',
                ],
                'tips' => [
                    'Saat Anda menekan "Buat SPPD" dari halaman ini, Nomor Surat Tugas dan seluruh data agenda akan langsung terisi otomatis di form SPPD.',
                ],
            ];
        }

        if (in_array($route, ['admin.agenda.index', 'agenda.index'], true)) {
            return [
                'key' => 'agenda',
                'title' => 'Daftar Manajemen Agenda Kegiatan',
                'subtitle' => 'Pemantauan jadwal penugasan, filter multi-kriteria, status pengisian laporan, dan aksi pengelolaan.',
                'category' => 'Agenda / Daftar Manajemen Agenda',
                'roles' => [$roleLabel],
                'condition_note' => "Anda sedang berada di daftar Agenda sebagai {$roleLabel}. Geser tabel ke kanan untuk mengakses tombol Aksi (Detail, Ubah, Hapus).",
                'summary' => 'Menampilkan tabel daftar seluruh agenda kegiatan lengkap dengan filter Pegawai, Tim, Kegiatan, Jenis Kepentingan, Bulan, Tahun, dan Status Laporan.',
                'flow' => [
                    ['step' => '1', 'title' => 'Filter Daftar Agenda', 'desc' => 'Gunakan filter Pegawai, Tim, Kegiatan, Bulan/Tahun, atau Status Laporan di atas tabel.'],
                    ['step' => '2', 'title' => 'Tambah Agenda Baru', 'desc' => 'Klik tombol "+ Tambah Agenda" di pojok kanan atas untuk membuat penugasan baru.'],
                    ['step' => '3', 'title' => 'Geser Tabel untuk Aksi', 'desc' => 'Scroll tabel ke samping kanan untuk menekan tombol Detail (mata), Ubah (pensil), atau Hapus.'],
                ],
                'steps' => [
                    'Gunakan barisan filter di bagian atas tabel untuk menyaring agenda yang ingin ditampilkan.',
                    'Klik tombol "Tambah Agenda" di kanan atas untuk membuat jadwal kegiatan baru.',
                    'Untuk melihat detail, mengedit, atau menghapus agenda, geser (scroll) tabel ke ujung kanan pada kolom "AKSI".',
                ],
                'tips' => [
                    'Kolom Aksi berada di ujung kanan mengikuti guliran tabel agar ruang baca kolom kegiatan dan pelaksanaan lebih lega.',
                ],
            ];
        }

        // =========================================================================
        // 5. CUTI (DAFTAR / TAMBAH / UBAH)
        // =========================================================================
        if (str_contains($route, 'cuti')) {
            $isForm = str_contains($route, 'create') || str_contains($route, 'edit');

            return [
                'key' => 'cuti',
                'title' => $isForm ? 'Formulir Data Cuti Pegawai' : 'Daftar Data Cuti Pegawai',
                'subtitle' => 'Pencatatan dan pemantauan jadwal cuti pegawai yang terhubung dengan proteksi bentrok agenda.',
                'category' => $eyebrow ?: 'Kepegawaian / Data Cuti',
                'roles' => [$roleLabel],
                'condition_note' => "Anda sedang membuka fitur Cuti sebagai {$roleLabel}.",
                'summary' => $isForm
                    ? 'Formulir untuk mencatat atau memperbarui periode cuti pegawai agar tersinkronisasi dengan Kalender Agenda dan validasi penugasan.'
                    : 'Menampilkan daftar jadwal cuti pegawai untuk memastikan penjadwalan kegiatan tidak bertabrakan dengan masa cuti.',
                'flow' => $isForm
                    ? [
                        ['step' => '1', 'title' => 'Pilih Pegawai & Jenis', 'desc' => 'Pilih nama pegawai dan jenis cuti (Cuti Tahunan, Sakit, Besar, dll.).'],
                        ['step' => '2', 'title' => 'Atur Tanggal Cuti', 'desc' => 'Masukkan Tanggal Mulai dan Tanggal Selesai masa cuti.'],
                        ['step' => '3', 'title' => 'Simpan Data Cuti', 'desc' => 'Klik Simpan agar jadwal cuti langsung aktif di Kalender Agenda.'],
                    ]
                    : [
                        ['step' => '1', 'title' => 'Filter & Cari Cuti', 'desc' => 'Saring jadwal cuti berdasarkan pegawai, jenis cuti, bulan, atau tahun.'],
                        ['step' => '2', 'title' => 'Tambah Data Cuti', 'desc' => 'Admin dapat menekan tombol "Tambah Cuti" untuk mencatat cuti baru.'],
                        ['step' => '3', 'title' => 'Proteksi Jadwal', 'desc' => 'Pegawai yang sedang cuti otomatis ditandai saat pembuatan Agenda.'],
                    ],
                'steps' => $isForm
                    ? [
                        'Pilih Pegawai dan Jenis Cuti pada kolom yang tersedia.',
                        'Tentukan Tanggal Mulai dan Tanggal Selesai cuti beserta keterangan tambahan.',
                        'Klik tombol Simpan untuk menyimpan data cuti.',
                    ]
                    : [
                        'Gunakan filter di bagian atas untuk melihat daftar cuti per periode atau per pegawai.',
                        'Jika Anda login sebagai Administrator, gunakan tombol "Tambah Cuti" untuk menginput data cuti baru.',
                    ],
                'tips' => [
                    'Sistem akan otomatis memberi peringatan apabila seorang pegawai dijadwalkan mengikuti agenda kegiatan pada tanggal cutinya.',
                ],
            ];
        }

        // =========================================================================
        // 6. REKAPITULASI (KEGIATAN / PEGAWAI / PERIODE / TUJUAN / KEPENTINGAN)
        // =========================================================================
        if (str_contains($route, 'rekap')) {
            return [
                'key' => 'rekap',
                'title' => $title ?: 'Rekapitulasi & Ekspor Laporan',
                'subtitle' => 'Analisis data penugasan pada halaman ' . $title . ' beserta fitur ekspor Excel, Word, dan PDF.',
                'category' => $eyebrow ?: 'Rekapitulasi Laporan',
                'roles' => [$roleLabel],
                'condition_note' => "Anda sedang membuka halaman {$title} sebagai {$roleLabel}.",
                'summary' => 'Menampilkan tabel analisis rekapitulasi berdasarkan dimensi yang Anda pilih di menu Rekap, lengkap dengan filter dinamis dan tombol unduh laporan resmi.',
                'flow' => [
                    ['step' => '1', 'title' => 'Atur Filter Data', 'desc' => 'Pilih filter Bulan, Tahun, Tim, atau kriteria spesifik pada halaman rekap ini.'],
                    ['step' => '2', 'title' => 'Tinjau Hasil Rekap', 'desc' => 'Periksa ringkasan angka dan rincian baris pada tabel rekapitulasi.'],
                    ['step' => '3', 'title' => 'Unduh Excel / Word / PDF', 'desc' => 'Klik tombol Export di bagian atas untuk mengunduh laporan sesuai filter aktif.'],
                ],
                'steps' => [
                    'Pilih parameter filter yang diinginkan pada bagian atas halaman, lalu terapkan filter.',
                    'Periksa hasil rekapitulasi yang ditampilkan pada tabel utama.',
                    'Klik tombol "Export Excel", "Unduh Word", atau "Unduh PDF" untuk mengunduh berkas laporan.',
                ],
                'tips' => [
                    'Hasil cetakan Word, PDF, dan Excel otomatis mengikuti filter yang sedang aktif di layar Anda.',
                ],
            ];
        }

        // =========================================================================
        // 7. MASTER DATA (PEGAWAI / TIM / KEGIATAN / KECAMATAN / KEPENTINGAN)
        // =========================================================================
        if (
            str_contains($route, 'admin.pegawai')
            || str_contains($route, 'admin.tim')
            || str_contains($route, 'admin.kegiatan')
            || str_contains($route, 'admin.kecamatan')
            || str_contains($route, 'admin.jenis-kepentingan')
        ) {
            $isForm = str_contains($route, 'create') || str_contains($route, 'edit');

            return [
                'key' => 'master',
                'title' => $title ?: 'Pengelolaan Master Data',
                'subtitle' => 'Panduan pengelolaan data referensi pada halaman ' . $title . '.',
                'category' => $eyebrow ?: 'Master Data',
                'roles' => ['Administrator'],
                'condition_note' => "Anda sedang berada di halaman {$title} (Master Data Administrator).",
                'summary' => $isForm
                    ? "Formulir ini digunakan untuk menambah atau memperbarui data referensi pada modul {$title} yang akan digunakan di seluruh form penjadwalan dan laporan."
                    : "Daftar referensi {$title} yang menjadi sumber pilihan utama pada pembuatan Agenda, SPPD, dan Rekapitulasi.",
                'flow' => $isForm
                    ? [
                        ['step' => '1', 'title' => 'Lengkapi Atribut Data', 'desc' => 'Isi seluruh kolom wajib pada formulir ' . $title . '.'],
                        ['step' => '2', 'title' => 'Periksa Keakuratan', 'desc' => 'Pastikan kode, nama, atau atribut pendukung sudah benar dan tidak duplikat.'],
                        ['step' => '3', 'title' => 'Simpan Master Data', 'desc' => 'Klik tombol Simpan; data langsung aktif di seluruh modul SIAP-BPS.'],
                    ]
                    : [
                        ['step' => '1', 'title' => 'Cari Data Referensi', 'desc' => 'Gunakan kolom pencarian untuk memeriksa data yang sudah terdaftar.'],
                        ['step' => '2', 'title' => 'Tambah Data Baru', 'desc' => 'Klik tombol Tambah di kanan atas untuk membuat entri referensi baru.'],
                        ['step' => '3', 'title' => 'Ubah / Hapus', 'desc' => 'Gunakan tombol aksi pada baris tabel untuk memperbarui atau menghapus data.'],
                    ],
                'steps' => $isForm
                    ? [
                        'Isi kolom-kolom pada formulir sesuai data resmi BPS Kabupaten Cirebon.',
                        'Klik tombol Simpan di bagian bawah untuk menyimpan perubahan.',
                    ]
                    : [
                        'Gunakan fitur pencarian/filter untuk menemukan data dengan cepat.',
                        'Klik tombol "+ Tambah" di pojok kanan atas untuk menambahkan data baru.',
                        'Gunakan tombol Edit (pensil) atau Hapus (tempat sampah) pada baris tabel.',
                    ],
                'tips' => [
                    'Data master yang masih terhubung dengan Agenda atau SPPD aktif dilindungi agar integritas laporan tetap terjaga.',
                ],
            ];
        }

        // =========================================================================
        // 8. FALLBACK KE MODUL UTAMA DENGAN KONTEKS HALAMAN AKTIF
        // =========================================================================
        $semua = self::semuaPanduan();
        $konteks = strtolower(trim($route . ' ' . $title . ' ' . $eyebrow));

        $key = match (true) {
            str_contains($route, 'kalender') || str_contains($konteks, 'kalender') => 'kalender',
            str_contains($route, 'pengeluaran') || str_contains($route, 'kuitansi') || str_contains($konteks, 'pengeluaran') || str_contains($konteks, 'kuitansi') => 'pengeluaran',
            str_contains($route, 'sppd') || str_contains($konteks, 'sppd') => 'sppd',
            str_contains($route, 'spj') || str_contains($konteks, 'spj') => 'spj',
            str_contains($route, 'persetujuan') || str_contains($konteks, 'persetujuan') => 'persetujuan',
            str_contains($route, 'pengaturan') || str_contains($route, 'template') || str_contains($route, 'roles') || str_contains($route, 'audit') => 'pengaturan',
            default => 'dashboard',
        };

        $panduan = $semua[$key] ?? $semua['dashboard'];
        if ($title !== '') {
            $panduan['title'] = $title;
        }
        $panduan['condition_note'] = "Anda sedang membuka halaman \"{$panduan['title']}\" sebagai {$roleLabel}.";

        return $panduan;
    }
}
