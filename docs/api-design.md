# API Design — SIAP-BPS (REST API v1 & Internal Web Endpoints)

Dokumen ini mendeskripsikan desain antarmuka pemrograman aplikasi (**REST API v1** dan endpoint JSON internal web) pada sistem **SIAP-BPS** (*Sistem Informasi Agenda Pegawai*).

---

## 1. Konvensi Umum

- **Base URL REST API v1:** `/api/v1`
- **Protokol & Format:** `HTTPS` / `HTTP`, `Content-Type: application/json`, `Accept: application/json` (kecuali unggah berkas menggunakan `multipart/form-data`).
- **Autentikasi:** Laravel Sanctum Bearer Token pada header:
  ```http
  Authorization: Bearer <plainTextToken>
  ```
- **Rate Limiting:**
  - `POST /api/v1/login`: middleware `throttle:api-login`
  - Seluruh endpoint terautentikasi `/api/v1/*`: middleware `auth:sanctum` & `throttle:api`

---

## 2. Standar Format Respons (Envelope)

### 2.1 Respons Sukses (`200 OK` / `201 Created`)
```json
{
  "message": "Data berhasil dimuat.",
  "data": {}
}
```

### 2.2 Respons Paginasi (`200 OK`)
```json
{
  "message": "Daftar agenda berhasil dimuat.",
  "data": [],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 72
  }
}
```

### 2.3 Respons Error (`401`, `403`, `404`, `422`, `429`)
```json
{
  "message": "NIP atau password yang Anda masukkan salah.",
  "errors": {
    "nip": [
      "NIP atau password yang Anda masukkan salah."
    ]
  }
}
```

| Kode HTTP | Makna |
| :--- | :--- |
| `200` | Permintaan berhasil diproses |
| `201` | Resource baru berhasil dibuat |
| `401` | Token tidak valid / belum login |
| `403` | Tidak memiliki izin (`Gate::authorize`) |
| `404` | Data atau berkas tidak ditemukan |
| `422` | Validasi input gagal atau aturan bisnis dilanggar |
| `429` | Melebihi batas *rate limit* |

---

## 3. Ringkasan Endpoint REST API v1

### 3.1 Autentikasi & Profil

| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/login` | Publik (`throttle:api-login`) | Login menggunakan NIP & password, menghasilkan Sanctum Bearer token |
| `POST` | `/api/v1/logout` | Bearer Token | Mencabut (*revoke*) token akses saat ini |
| `GET` | `/api/v1/me` | Bearer Token | Mengambil profil pengguna aktif, tim, permissions, dan preferensi notifikasi |
| `PUT` | `/api/v1/profile/password` | Bearer Token | Mengubah password pengguna |
| `PUT` | `/api/v1/profile/preferensi-notifikasi` | Bearer Token | Mengubah email, nomor WhatsApp, dan preferensi kanal notifikasi |

#### `POST /api/v1/login`
- **Request Body:**
  ```json
  {
    "nip": "199001012015031001",
    "password": "********",
    "device_name": "siap-bps-mobile"
  }
  ```
- **Response `200`:**
  ```json
  {
    "message": "Login berhasil.",
    "data": {
      "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
      "token_type": "Bearer",
      "user": {
        "id": 1,
        "nip": "199001012015031001",
        "name": "Nama Pegawai",
        "email": "pegawai@bps.go.id",
        "no_whatsapp": "081234567890",
        "jabatan": "Statistisi Ahli Pertama",
        "golongan": "III/a",
        "status_kepegawaian": "PNS",
        "unit_kerja": "BPS Kabupaten Cirebon",
        "role": "pegawai",
        "role_label": "Pegawai",
        "is_active": true,
        "tim_id": 2,
        "tim": {
          "id": 2,
          "nama": "Tim IPDS",
          "kode": "IPDS"
        },
        "permissions": ["kalender.view-own", "agenda.view-own", "agenda.create-own"],
        "preferensi_notifikasi": {
          "internal_enabled": true,
          "email_enabled": false,
          "whatsapp_enabled": true,
          "agenda_enabled": true,
          "cuti_enabled": true
        }
      }
    }
  }
  ```

#### `PUT /api/v1/profile/password`
- **Request Body:**
  ```json
  {
    "current_password": "password_lama",
    "password": "password_baru_min_8",
    "password_confirmation": "password_baru_min_8"
  }
  ```

#### `PUT /api/v1/profile/preferensi-notifikasi`
- **Request Body:**
  ```json
  {
    "email": "pegawai@bps.go.id",
    "no_whatsapp": "081234567890",
    "internal_enabled": true,
    "email_enabled": false,
    "whatsapp_enabled": true,
    "agenda_enabled": true,
    "cuti_enabled": true
  }
  ```

---

### 3.2 Dashboard & Master Referensi

| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/dashboard` | Bearer Token | Ringkasan statistik bulan berjalan, 5 agenda terdekat, 3 cuti terdekat, dan 5 notifikasi terbaru |
| `GET` | `/api/v1/master/options` | Bearer Token | Daftar master aktif untuk dropdown (`kegiatan`, `jenis_kepentingan`, `kecamatan`) |

#### `GET /api/v1/dashboard`
- **Response `200`:**
  ```json
  {
    "message": "Ringkasan dashboard berhasil dimuat.",
    "data": {
      "ringkasan": {
        "bulan_label": "November 2026",
        "agenda_bulan_ini": 6,
        "agenda_sudah_lapor": 4,
        "agenda_belum_lapor": 2,
        "cuti_tahun_ini": 1,
        "notifikasi_belum_dibaca": 3
      },
      "agenda_terdekat": [],
      "cuti_terdekat": [],
      "notifikasi_terbaru": []
    }
  }
  ```

---

### 3.3 Agenda Kegiatan

| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/agenda` | Bearer Token | Daftar agenda (terpaginasi) dengan filter pencarian, periode, kegiatan, dan status laporan |
| `POST` | `/api/v1/agenda` | Bearer Token | Membuat agenda baru |
| `GET` | `/api/v1/agenda/{agenda}` | Bearer Token | Detail satu agenda beserta relasi dan dokumentasi |
| `PUT` | `/api/v1/agenda/{agenda}` | Bearer Token | Memperbarui data agenda |
| `DELETE` | `/api/v1/agenda/{agenda}` | Bearer Token | Menghapus agenda beserta seluruh file dokumentasinya |

#### `GET /api/v1/agenda`
- **Query Parameters:**
  - `cari` atau `search` (`string`): kata kunci nama kegiatan, nomor surat tugas, kecamatan, atau tujuan lain
  - `bulan` (`int`, 1–12): filter bulan pelaksanaan
  - `tahun` (`int`): filter tahun pelaksanaan
  - `kegiatan` atau `kegiatan_id` (`int`): filter ID kegiatan
  - `status_laporan` (`belum` | `sudah`): filter kelengkapan laporan
  - `user_id` (`int`, khusus Admin / izin `agenda.view-all`): filter pegawai tertentu
  - `mine` (`bool`): paksa hanya menampilkan agenda milik pengguna login
  - `per_page` (`int`, default `15`, maks `100`): jumlah item per halaman

#### `POST /api/v1/agenda` & `PUT /api/v1/agenda/{agenda}`
- **Request Body:**
  ```json
  {
    "user_id": 5,
    "kegiatan_id": 12,
    "jenis_kepentingan_id": 1,
    "kecamatan_id": 4,
    "tujuan_lain": null,
    "tanggal_mulai": "2026-11-28",
    "tanggal_selesai": "2026-11-29",
    "no_surat_tugas": "B-2365/32090/VS.100/2026",
    "keterangan": "Pengawasan lapangan survei.",
    "laporan": null
  }
  ```
  *(Untuk role non-admin, `user_id` otomatis diisi dengan ID pengguna yang login.)*

---

### 3.4 Dokumentasi Agenda

| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/agenda/{agenda}/dokumentasi` | Bearer Token | Unggah dokumentasi agenda (maksimal 5 file per agenda; JPG, JPEG, PNG, PDF) |
| `GET` | `/api/v1/dokumentasi/{dokumentasi}/unduh` | Bearer Token | Mengunduh file dokumentasi (`StreamedResponse`) |
| `DELETE` | `/api/v1/agenda/{agenda}/dokumentasi/{dokumentasi}` | Bearer Token | Menghapus file dokumentasi |

#### `POST /api/v1/agenda/{agenda}/dokumentasi`
- **Content-Type:** `multipart/form-data`
- **Field:** `dokumentasi[]` (array file: `.jpg`, `.jpeg`, `.png`, `.pdf`)

---

### 3.5 Cuti Saya

| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/cuti-saya` | Bearer Token | Daftar riwayat cuti pribadi (terpaginasi) |

- **Query Parameters:**
  - `tahun` (`int`, opsional): filter tahun cuti
  - `per_page` (`int`, default `15`, maks `100`)

---

### 3.6 Kalender

| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/kalender/events` | Bearer Token | Mengambil daftar event agenda (`DL`) dan cuti (`CT`) untuk kalender |

- **Query Parameters:**
  - `start` & `end` (`Y-m-d`, opsional): rentang tanggal kalender; jika kosong memakai `bulan` & `tahun` (default bulan berjalan)
  - `mine` (`bool`, default `true` untuk admin jika ingin melihat milik sendiri)
  - `user_id` (`int`, khusus admin saat `mine=false`)
- **Catatan Warna Event Cuti (`CT`):**
  - `#DC2626` (merah) untuk cuti berstatus `menunggu_persetujuan`
  - `#16A34A` (hijau) untuk cuti berstatus `disetujui`
  - Cuti berstatus `ditolak` tidak ditampilkan di kalender

---

### 3.7 Notifikasi

| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/notifikasi` | Bearer Token | Daftar notifikasi aplikasi pengguna (terpaginasi + `meta.unread_count`) |
| `PATCH` | `/api/v1/notifikasi/{id}/dibaca` | Bearer Token | Menandai satu notifikasi sebagai sudah dibaca |
| `PATCH` | `/api/v1/notifikasi/dibaca-semua` | Bearer Token | Menandai seluruh notifikasi belum dibaca sebagai sudah dibaca |

- **Query Parameters `GET /api/v1/notifikasi`:**
  - `status` (`unread` | `read`, opsional)
  - `per_page` (`int`, default `15`, maks `100`)

---

## 4. Endpoint JSON Internal Web (Session Auth)

Selain REST API `/api/v1/*`, aplikasi web menggunakan beberapa endpoint JSON berbasis session (`middleware('auth')` di `routes/web.php`) untuk kebutuhan UI interaktif:

| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/api/kalender/events` | Feed event FullCalendar web (`DL` & `CT` ringkasan per tanggal, mendukung filter `user_id`, `tim_id`, `kegiatan_id`) |
| `GET` | `/api/surat-tugas-sheet` | Pencarian data nomor surat tugas dari integrasi Google Sheets |
| `GET` | `/api/arsip-surat-tugas` | Pencarian arsip nomor surat tugas terintegrasi (SI-TERBIT) |

