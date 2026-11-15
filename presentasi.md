# SKRIP & PANDUAN LENGKAP PRESENTASI SISTEM INFORMASI SIAP-BPS
**Sistem Informasi Agenda Pegawai (SIAP-BPS) — BPS Kabupaten Cirebon**  
*Tagline: "Jadwal Tertata, Kegiatan Terpadu"*

---

## DAFTAR ISI
1. [Ringkasan Eksekutif & Identitas Proyek](#1-ringkasan-eksekutif--identitas-proyek)
2. [Struktur & Estimasi Durasi Presentasi](#2-struktur--estimasi-durasi-presentasi)
3. [Akun Demo & Persiapan Teknis](#3-akun-demo--persiapan-teknis)
4. [Skrip Presentasi Per Bagian (Kata Demi Kata)](#4-skrip-presentasi-per-bagian-kata-demi-kata)
   - [Bagian 1: Pembukaan & Latar Belakang Masalah](#bagian-1-pembukaan--latar-belakang-masalah-2-menit)
   - [Bagian 2: Solusi & Gambaran Umum SIAP-BPS](#bagian-2-solusi--gambaran-umum-siap-2-menit)
   - [Bagian 3: Pembahasan Fitur Role Pegawai](#bagian-3-pembahasan-fitur-role-pegawai-6-menit)
   - [Bagian 4: Pembahasan Fitur Role Admin](#bagian-4-pembahasan-fitur-role-admin-5-menit)
   - [Bagian 5: Fitur Unggulan (Killer Features)](#bagian-5-fitur-unggulan-killer-features-3-menit)
   - [Bagian 6: Penutup & Kesimpulan](#bagian-6-penutup--kesimpulan-2-menit)
5. [Panduan Skenario Live Demo (Langkah Demi Langkah)](#5-panduan-skenario-live-demo-langkah-demi-langkah)
6. [Antisipasi Tanya Jawab (Q&A Defense)](#6-antisipasi-tanya-jawab-qa-defense)

---

## 1. RINGKASAN EKSEKUTIF & IDENTITAS PROYEK

- **Nama Aplikasi**: SIAP-BPS (Sistem Informasi Agenda Pegawai)
- **Instansi Sasaran**: Badan Pusat Statistik (BPS) Kabupaten Cirebon
- **Latar Belakang Utama**:
  1. *Jadwal Tumpang Tindih (Schedule Overlap)*: Pegawai sering kali ditugaskan ke lapangan pada hari yang sama dengan jadwal rapat penting, kegiatan survei lain, atau masa cuti pegawai.
  2. *Administrasi Perjalanan Dinas Terfragmentasi*: Dokumen SPPD, Laporan Hasil Perjalanan Dinas, Dokumentasi Foto, Daftar Pengeluaran Riil, hingga Kwitansi dibuat terpisah secara manual menggunakan pengolah kata/tabel konvensional, rentan inkonsistensi nomor surat, tanggal, dan format baku.
  3. *Kesulitan Pemantauan & Rekapitulasi Real-Time*: Pimpinan dan Bagian Umum kesulitan melihat peta sebaran penugasan pegawai antar tim secara transparan dan cepat.
- **Tujuan Utama SIAP-BPS**:
  Mengintegrasikan kalender operasional terpadu dengan sistem otomatisasi dokumen SPPD, pengeluaran riil, kwitansi dinas, cuti, dan tracking pertanggungjawaban (SPJ) dalam satu portal web terpadu dengan pencegahan bentrok otomatis.

---

## 2. STRUKTUR & ESTIMASI DURASI PRESENTASI

| Sesi | Topik Bahasan | Waktu |
|---|---|---|
| **01** | Salam Pembuka, Problem Statement & Urgensi SIAP-BPS | 2 Menit |
| **02** | Visi Solusi & Arsitektur SIAP-BPS | 2 Menit |
| **03** | Deep-Dive: **Fitur Role Pegawai** (Ruang Kerja Mandiri) | 6 Menit |
| **04** | Deep-Dive: **Fitur Role Admin** (Tata Kelola & Pengawasan) | 5 Menit |
| **05** | Demo Fitur Unggulan (Anti-Bentrok, Translok 4 Hal, TTD Digital) | 3 Menit |
| **06** | Penutup, Nilai Manfaat & Tanya Jawab | 2+ Menit |
| **Total** | **Sesi Presentasi Inti** | **~20 Menit** |

---

## 3. AKUN DEMO & PERSIAPAN TEKNIS

Sebelum presentasi dimulai, pastikan telah membuka dua tab browser atau dua window berbeda:
1. **Window 1 (Role Pegawai - Browser Reguler / Mode Standar)**
   - URL: `http://127.0.0.1:8000/login`
   - NIP / Username: `user`
   - Password: `user`
   - Nama Akun: **User Testing** (Role: Pegawai)
2. **Window 2 (Role Admin - Incognito / Browser Kedua)**
   - URL: `http://127.0.0.1:8000/login`
   - NIP / Username: `000000000000000001`
   - Password: `admin123`
   - Nama Akun: **Administrator SIAP-BPS** (Role: Admin)

---

## 4. SKRIP PRESENTASI PER BAGIAN (KATA DEMI KATA)

---

### BAGIAN 1: PEMBUKAAN & LATAR BELAKANG MASALAH (2 Menit)

> **[Narasi Pembicara - Berdiri Tegak, Intonasi Ramah dan Percaya Diri]**
>
> "Assalamu’alaikum Warahmatullahi Wabarakatuh,  
> Selamat pagi/siang kepada Bapak/Ibu dosen penguji, pembimbing, serta rekan-rekan yang saya hormati.
>
> Pada kesempatan hari ini, perkenankan saya memaparkan sebuah solusi digital yang kami rancang khusus untuk Badan Pusat Statistik Kabupaten Cirebon, bernama **SIAP-BPS — Sistem Informasi Agenda Pegawai**, dengan visi: *'Jadwal Tertata, Kegiatan Terpadu'*.
>
> Mengapa sistem ini lahir?  
> Di institusi sebesar BPS Kabupaten Cirebon, ritme kerja diwarnai oleh berbagai sensus, survei lapangan, pengawasan ke kecamatan, koordinasi lintas tim, hingga tugas kedinasan luar kantor yang berlangsung bersamaan setiap bulannya.
>
> Selama ini, kami mengidentifikasi tiga kendala mendasar:
> 1. **Bentrok Jadwal Pegawai**: Kerap terjadi seorang pegawai dijadwalkan turun ke lapangan padahal yang bersangkutan sedang menjalankan surat tugas lain, agenda rapat koordinasi pimpinan, atau bahkan sedang berada dalam masa cuti kerja resmi.
> 2. **Beban Dokumen Pertanggungjawaban Manual**: Pasca perjalanan dinas, pegawai harus menyusun berkas berlapis-lapis: mulai dari Laporan Pelaksanaan, Lampiran Foto Geotag, Daftar Pengeluaran Riil, hingga Lembar Kwitansi Resmi. Format manual sering memicu inkonsistensi penomoran, salah hitung nominal, dan keterlambatan pengumpulan SPJ.
> 3. **Visibilitas Manajemen yang Terfragmentasi**: Pimpinan dan pengelola kepegawaian tidak memiliki dashboard tunggal yang secara *real-time* memetakan: *'Hari ini siapa bertugas ke mana, dengan kendaraan apa, dan apakah beban kerja terdistribusi secara merata?'*
>
> Untuk menjawab tantangan inilah, kami membangun **SIAP-BPS**."

---

### BAGIAN 2: SOLUSI & GAMBARAN UMUM SIAP-BPS (2 Menit)

> **[Narasi Pembicara - Tunjukkan Slide Diagram / Logo SIAP-BPS]**
>
> "SIAP-BPS bukan sekadar aplikasi kalender biasa, melainkan sebuah **ekosistem operasional terpadu** yang menjembatani perencanaan agenda harian dengan administrasi keuangan perjalanan dinas berbasis standar tata kelola BPS.
>
> Sistem ini memiliki dua peran pengguna utama yang saling terhubung:
> 1. **Role Pegawai**: Dirancang fokus pada kemudahan personal pegawai dalam merencanakan kegiatan, melihat kalender terpadu, mencatat laporan lapangan, mengajukan SPPD, mencatat pengeluaran riil, mengunduh paket berkas otomatis, hingga pengajuan cuti.
> 2. **Role Administrator**: Dirancang sebagai ruang kendali menyeluruh untuk mengelola master data pegawai, tim, dan kegiatan; mengawasi kalender instansi; menyetujui alur SPPD & SPJ (*multi-level approval*); mengonfigurasi template dokumen resmi; serta menarik rekapitulasi data secara komprehensif.
>
> Mari kita bedah tuntas fitur-fitur dari kedua peran tersebut."

---

### BAGIAN 3: PEMBAHASAN FITUR ROLE PEGAWAI (6 Menit)

> **[Narasi Pembicara - Arahkan ke Layar Tampilan Role Pegawai]**
>
> "Pertama, mari kita tinjau apa saja ruang kerja yang dinikmati oleh **Pegawai**:
>
> 1. **Dashboard Personal Pegawai**  
>    Saat login, pegawai disambut dengan ringkasan aktivitasnya: agenda yang sedang berlangsung, status tindak lanjut laporan dinas, kuota cuti tahunan yang tersisa, serta notifikasi persetujuan dokumen.
>
> 2. **Kalender Aktivitas Terpadu (Kalender Saya & Tim)**  
>    Pegawai dapat melihat kalender interaktif yang menyatukan agenda mandiri, agenda tim kerja, hingga jadwal cuti rekan kerja. Terdapat kode warna visual yang membedakan jenis kegiatan sehingga transparansi jadwal tercipta secara natural.
>
> 3. **Manajemen Agenda & Validasi Anti-Bentrok Pintar**  
>    Ketika pegawai membuat agenda baru, SIAP-BPS menyematkan algoritma cerdas:
>    - Sistem langsung memverifikasi apakah tanggal yang dipilih bertubrukan dengan agenda pegawai yang sudah ada.
>    - Sistem memblokir otomatis jika tanggal penugasan jatuh pada rentang cuti pegawai yang telah disetujui.
>    Dengan demikian, tidak akan ada lagi istilah *double-booking* jadwal kerja.
>
> 4. **Pencatatan Laporan & Dokumentasi Lapangan**  
>    Setiap agenda selesai, pegawai tidak perlu bingung menyusun laporan dari nol. Pegawai cukup memasukkan hasil pencapaian di web dan mengunggah foto dokumentasi kegiatan. Foto ini nantinya otomatis tersemat secara rapi pada lembar laporan resmi.
>
> 5. **Pengajuan & Pemantauan SPPD Mandiri**  
>    Pegawai dapat membuat Surat Perintah Perjalanan Dinas (SPPD) yang langsung terhubung dengan nomor surat tugas agenda, kota asal, kota/kecamatan tujuan (misalnya Kecamatan Mundu atau Pasaleman), alat angkut, serta rincian pagu biaya standar.
>
> 6. **Pengeluaran Riil & Berkas Kwitansi Otomatis**  
>    Inilah salah satu fitur paling disukai pegawai:
>    - Pegawai mencatat bukti riil pengeluaran di menu **Pengeluaran Riil & Kuitansi**, lengkap dengan upload bukti fisik (struk/tiket/nota).
>    - SIAP-BPS secara instan menghasilkan lembar **Kwitansi Resmi BPS** dengan terbilang otomatis, rincian biaya yang akurat, serta 3 kolom tanda tangan resmi: Bendahara Pengeluaran, PPK, dan Yang Menerima.
>    - Lembar kuitansi ini dapat diunduh dalam format Word (.docx) maupun PDF (.pdf) dengan tata letak baku BPS.
>
> 7. **Layanan Cuti Mandiri**  
>    Pegawai dapat memantau jatah cuti, mengajukan permohonan cuti, dan melihat status persetujuannya secara transparan tanpa perlu bolak-balik menanyakan ke bagian umum."

---

### BAGIAN 4: PEMBAHASAN FITUR ROLE ADMIN (5 Menit)

> **[Narasi Pembicara - Pindah ke Layar Tampilan Role Admin]**
>
> "Beralih ke sisi tata kelola, **Role Administrator** dibekali instrumen pengawasan dan kendali yang sangat lengkap:
>
> 1. **Executive Admin Dashboard**  
>    Menampilkan metrik agregat: total agenda instansi bulan berjalan, volume SPPD aktif, sebaran kegiatan per tim kerja, serta pemantauan pegawai yang sedang bertugas di luar kantor hari ini.
>
> 2. **Master Data Kepegawaian & Tim Kerja**  
>    Admin mengelola data inti organisasi secara modular:
>    - **Master Pegawai**: Data NIP, nama lengkap, jabatan, pangkat/golongan ruang, status kepegawaian (PNS/PPPK), unit kerja, dan hak akses akun.
>    - **Master Tim Kerja**: Mengakomodasi struktur tim di BPS Kabupaten Cirebon, seperti Tim IPDS, Statistik Sosial, Distribusi, Produksi, Neraca Wilayah, dan Subbagian Umum.
>    - **Master Wilayah & Jenis Kepentingan**: Daftar 40 kecamatan di Kabupaten Cirebon dan kategori urgensi tugas.
>
> 3. **Manajemen Alur Persetujuan (Workflow & Approval Flow)**  
>    Admin memiliki fleksibilitas mengatur alur verifikasi dokumen kedinasan:
>    - Menentukan siapa pejabat pembuat komitmen (PPK), siapa pejabat penandatangan tugas, dan peran pemeriksa kelengkapan berkas.
>    - Setiap tahapan tercatat dalam riwayat persetujuan (*approval history*) dengan status yang jelas: *Diajukan, Diperiksa, Disetujui, Revisi,* atau *Ditolak*.
>
> 4. **Konfigurasi Template & Pejabat Penandatangan**  
>    Admin tidak perlu memprogram ulang kode jika terjadi rotasi pejabat. Melalui menu **Pengaturan Laporan**, admin dapat mengubah nama Kepala Kantor, nama PPK, nama Bendahara, NIP, serta tempat cetak dokumen dengan sekali simpan.
>
> 5. **Modul Rekapitulasi Eksekutif (Export Multi-Format)**  
>    Admin dapat menarik laporan berkala dalam berbagai dimensi:
>    - Rekapitulasi per Kegiatan.
>    - Rekapitulasi per Pegawai.
>    - **Rekapitulasi Matriks Periode (Kalender Harian)**: Menampilkan tabel matriks tanggal 1 sampai 31 yang memperlihatkan distribusi hari dinas dan hari cuti setiap pegawai.
>    - Seluruh rekap dapat diekspor langsung ke **Excel**, **PDF**, maupun **Word** untuk keperluan audit dan pelaporan ke BPS Provinsi.
>
> 6. **Audit Trail & Keamanan Sistem**  
>    SIAP-BPS mencatat *Audit Log* atas aksi-aksi penting pengguna (siapa yang membuat, mengubah, menyetujui, atau menghapus data) demi menjamin integritas dan akuntabilitas data organisasi."

---

### BAGIAN 5: FITUR UNGGULAN / KILLER FEATURES (3 Menit)

> **[Narasi Pembicara - Tekankan Intonasi, Tunjukkan Bukti Fisik / Hasil Cetak]**
>
> "Bapak/Ibu sekalian, ada empat inovasi utama yang menjadi keunggulan pembeda (*competitive edge*) SIAP-BPS:
>
> 1. **Paket Laporan Translok Lengkap 4 Halaman (Word & PDF Siap Cetak)**  
>    Hanya dengan menekan satu tombol **'Unduh Laporan Translok'**, sistem secara otomatis mengompilasi bundel 4 halaman resmi berstandar BPS:
>    - **Halaman 1**: Laporan Hasil Perjalanan Dinas (Dasar hukum, maksud tujuan, kegiatan, dan hasil yang dicapai).
>    - **Halaman 2**: Lembar Dokumentasi Foto Kegiatan Lapangan.
>    - **Halaman 3**: Daftar Pengeluaran Riil ber-Kop resmi Logo BPS.
>    - **Halaman 4**: Lembar **Kwitansi Resmi BPS** dengan 3 kolom tanda tangan yang presisi.  
>    *Ini menghemat waktu penyusunan dokumen dari hitungan jam menjadi hitungan detik.*
>
> 2. **Algoritma Pencegahan Bentrok Jadwal Terintegrasi Cuti**  
>    Sistem mencegah kesalahan manusia (*human error*) dengan menolak pembuatan agenda jika pegawai sedang bertugas di tempat lain atau sedang mengambil cuti resmi.
>
> 3. **Tanda Tangan Digital & Verifikasi Publik QR Code**  
>    Setiap berkas kedinasan dan kwitansi dapat disahkan dengan tanda tangan digital tersertifikasi internal yang dilengkapi QR code. Siapa pun dapat memverifikasi keaslian dokumen secara publik tanpa perlu membuka login admin.
>
> 4. **Tracking SPJ Terpadu**  
>    Melacak alur pertanggungjawaban keuangan mulai dari penyerahan berkas awal, verifikasi kelengkapan bukti riil oleh bendahara, pengajuan pencairan pagu, hingga status lunas terbayar."

---

### BAGIAN 6: PENUTUP & KESIMPULAN (2 Menit)

> **[Narasi Pembicara - Penutup Berbobot dan Mengundang Interaksi]**
>
> "Sebagai kesimpulan, **SIAP-BPS** berhasil mendigitalkan tata kelola kegiatan dan perjalanan dinas di BPS Kabupaten Cirebon secara holistik:
> - Mengubah proses manual yang terpisah-pisah menjadi alur kerja digital yang terpadu.
> - Mengeliminasi potensi konflik penugasan dan tumpang tindih jadwal hingga *zero collision*.
> - Menjamin kepatuhan format administrasi keuangan dinas sesuai tata naskah dinas BPS.
>
> Dengan SIAP-BPS, pegawai bekerja lebih tenang dan fokus di lapangan, administrasi keuangan tertata rapi, serta pimpinan memiliki visibilitas penuh dalam pengambilan keputusan.
>
> Demikian paparan yang dapat saya sampaikan. Selanjutnya, saya menyambut baik kritik, saran, masukan, maupun pertanyaan dari Bapak/Ibu sekalian.
>
> Terima kasih atas perhatiannya.  
> Wabillahi taufiq wal hidayah,  
> Wassalamu’alaikum Warahmatullahi Wabarakatuh."

---

## 5. PANDUAN SKENARIO LIVE DEMO (LANGKAH DEMI LANGKAH)

Gunakan skenario ini saat memandu jalannya presentasi langsung di depan layar proyektor:

```
[LANGKAH 1] Login sebagai Pegawai (user / user)
  ├── Masuk ke halaman Dashboard Pegawai: perlihatkan sambutan & status agenda.
  ├── Buka menu 'Kalender Saya': perlihatkan agenda terpadu.
  └── Buka menu 'Agenda Saya' -> Klik salah satu Agenda:
        ├── Perlihatkan tab 'Pelaksanaan Kegiatan', 'Laporan', dan 'Dokumentasi'.
        └── Klik dropdown 'Unduh Laporan':
              └── Klik 'Format PDF (Hal. 4 Kwitansi)':
                    └── Buka file PDF: Tunjukkan 4 halaman lengkap yang rapi!
                         (Hal 1 Laporan -> Hal 2 Foto -> Hal 3 Riil -> Hal 4 Kwitansi).

[LANGKAH 2] Perlihatkan Detail SPPD & Kwitansi
  ├── Buka menu 'SPPD' -> Klik Detail SPPD:
  ├── Tunjukkan tombol 'Unduh Dokumen' (Kwitansi Word & PDF).
  ├── Klik tombol hijau 'Pengeluaran Riil & Kuitansi':
  └── Tunjukkan tabel Berkas Kuitansi -> Klik ikon Mata (Pratinjau Kuitansi resmi BPS).

[LANGKAH 3] Uji Coba Pencegahan Bentrok Jadwal
  ├── Buat agenda baru pada tanggal yang sama dengan agenda yang sudah ada atau tanggal cuti.
  └── Tunjukkan sistem menolak dengan pesan peringatan bentrok jadwal yang komunikatif.

[LANGKAH 4] Pindah Window -> Login sebagai Admin (000000000000000001 / admin123)
  ├── Tunjukkan Dashboard Admin dengan statistik agregat seluruh pegawai.
  ├── Tunjukkan Master Data: Menu Pegawai, Tim, dan Kecamatan.
  ├── Buka menu 'Rekap' -> 'Rekap Periode':
  │     └── Tunjukkan tampilan Matriks Harian (tanggal 1 s.d. 31) dan tombol ekspor Excel/PDF.
  └── Buka menu 'Pengaturan Laporan':
        └── Tunjukkan kemudahan mengubah data penandatangan (Kepala/PPK/Bendahara) tanpa koding.
```

---

## 6. ANTISIPASI TANYA JAWAB (Q&A DEFENSE)

Berikut adalah pertanyaan yang paling sering diajukan penguji/audiens beserta jawaban terbaiknya:

### Q1: Apa perbedaan mendasar SIAP-BPS dengan Google Calendar atau aplikasi kalender umum?
> **Jawaban**:  
> "Google Calendar hanya mencatat waktu tanpa konteks administrasi dinas. SIAP-BPS menghubungkan jadwal secara langsung dengan **Surat Tugas, SPPD, Pagu Anggaran, Dokumentasi Geotag, Daftar Pengeluaran Riil, Kwitansi resmi BPS, dan Kuota Cuti**. Selain itu, SIAP-BPS memiliki aturan validasi khusus instansi, alur persetujuan bertingkat (*approval workflow*), serta ekspor dokumen berstandar tata naskah dinas yang tidak dimiliki kalender umum."

### Q2: Bagaimana jika terjadi perubahan pejabat (misal PPK atau Kepala BPS berganti)? Apakah harus mengubah kode program?
> **Jawaban**:  
> "Tidak perlu menyentuh kode sama sekali. Di role Admin telah tersedia menu **Pengaturan Laporan**. Admin cukup memperbarui nama pejabat, NIP, serta jabatan penandatangan, maka seluruh dokumen PDF dan Word yang diekspor otomatis menyesuaikan dengan data terbaru secara *real-time*."

### Q3: Bagaimana mekanisme SIAP-BPS mencegah kecurangan atau manipulasi kuitansi pengeluaran riil?
> **Jawaban**:  
> "Setiap bukti pengeluaran riil wajib melampirkan file nota/bukti fisik. Terdapat alur verifikasi oleh verifikator/bagian keuangan sebelum kuitansi disetujui. Selain itu, SIAP-BPS mencatat jejak aktivitas (*Audit Log*) dan mendukung Tanda Tangan Digital dengan verifikasi QR Code publik untuk memastikan keabsahan dokumen."

### Q4: Apakah format cetak Word dan PDF sudah sesuai dengan format resmi BPS Kabupaten Cirebon?
> **Jawaban**:  
> "Sudah 100% sesuai. Kami menyelaraskan tata letak dokumen berdasarkan contoh fisik asli BPS Kabupaten Cirebon, mulai dari jenis font baku (Times New Roman), kop instansi, struktur titik dua sejajar, hingga 3 kolom penandatanganan: Bendahara Pengeluaran (lunas pada tanggal), Pejabat Pembuat Komitmen (setuju dibayar), dan Pegawai yang menerima."

---

*Disusun secara khusus untuk memandu presentasi SIAP-BPS Kabupaten Cirebon.*

