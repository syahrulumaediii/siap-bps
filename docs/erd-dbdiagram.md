# ERD Database SIAP-BPS (Format DBML untuk dbdiagram.io)

Dokumen ini berisi kode **DBML (Database Markup Language)** yang merepresentasikan struktur basis data aplikasi **SIAP-BPS** (*Sistem Informasi Agenda Pegawai*) saat ini (tanpa modul SPPD yang telah dihapus).

## Cara Menggunakan di dbdiagram.io
1. Buka [https://dbdiagram.io/d](https://dbdiagram.io/d).
2. Salin seluruh isi blok kode `dbml` di bawah ini.
3. Tempel (*paste*) ke panel editor di sebelah kiri pada `dbdiagram.io` — diagram ERD akan langsung ter-render otomatis.

---

## Kode DBML

```dbml
Project siap_bps {
  database_type: 'MySQL'
  Note: 'Entity Relationship Diagram (ERD) Aplikasi SIAP-BPS — Sistem Informasi Agenda Pegawai'
}

// ==========================================================
// 1. MASTER DATA & ORGANISASI
// ==========================================================

Table users {
  id bigint [pk, increment]
  nip varchar(18) [unique, not null]
  email varchar(255) [unique, null]
  no_whatsapp varchar(20) [unique, null]
  name varchar(150) [not null]
  jabatan varchar(100) [not null]
  golongan varchar(10) [null]
  status_kepegawaian varchar(10) [not null]
  unit_kerja varchar(150) [not null]
  tim_id bigint [null, ref: > tim.id]
  role varchar(20) [not null, default: 'pegawai', note: 'admin | pimpinan | pegawai']
  is_active boolean [not null, default: true]
  password varchar(255) [not null]
  remember_token varchar(100) [null]
  created_at timestamp [null]
  updated_at timestamp [null]
  deleted_at timestamp [null]
}

Table tim {
  id bigint [pk, increment]
  kode varchar(50) [unique, null]
  nama varchar(150) [not null]
  warna varchar(20) [null]
  keterangan text [null]
  kepala_tim_id bigint [null, ref: > users.id]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table kegiatan {
  id bigint [pk, increment]
  kode varchar(50) [null]
  nama varchar(255) [not null]
  tim_id bigint [not null, ref: > tim.id]
  ketua_tim_id bigint [null, ref: > users.id]
  tahun smallint [not null]
  periode_mulai date [null]
  periode_selesai date [null]
  jadwal_teks varchar(255) [null]
  warna varchar(20) [null]
  is_active boolean [not null, default: true]
  created_at timestamp [null]
  updated_at timestamp [null]
  deleted_at timestamp [null]
}

Table kecamatan {
  id bigint [pk, increment]
  kode varchar(20) [unique, null]
  nama varchar(150) [not null]
  nilai_transport decimal(15,2) [not null, default: 0]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table jenis_kepentingan {
  id bigint [pk, increment]
  nama varchar(150) [not null]
  is_active boolean [not null, default: true]
  created_at timestamp [null]
  updated_at timestamp [null]
}

// ==========================================================
// 2. AGENDA, DOKUMENTASI & CUTI
// ==========================================================

Table agenda {
  id bigint [pk, increment]
  user_id bigint [not null, ref: > users.id]
  kegiatan_id bigint [not null, ref: > kegiatan.id]
  jenis_kepentingan_id bigint [not null, ref: > jenis_kepentingan.id]
  kecamatan_id bigint [null, ref: > kecamatan.id]
  tujuan_lain varchar(255) [null]
  tanggal_mulai date [not null]
  tanggal_selesai date [not null]
  no_surat_tugas varchar(150) [null]
  keterangan text [null]
  laporan text [null]
  created_by bigint [null, ref: > users.id]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table dokumentasi {
  id bigint [pk, increment]
  agenda_id bigint [not null, ref: > agenda.id]
  nama_file varchar(255) [not null]
  path varchar(255) [not null]
  tipe_file varchar(100) [not null]
  ukuran bigint [not null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table cuti {
  id bigint [pk, increment]
  user_id bigint [not null, ref: > users.id]
  tanggal_mulai date [not null]
  tanggal_selesai date [not null]
  jenis_cuti varchar(100) [not null]
  keterangan text [null]
  status varchar(30) [not null, default: 'menunggu_persetujuan', note: 'menunggu_persetujuan | disetujui | ditolak']
  disetujui_oleh bigint [null, ref: > users.id]
  disetujui_pada timestamp [null]
  catatan_penolakan text [null]
  created_by bigint [null, ref: > users.id]
  created_at timestamp [null]
  updated_at timestamp [null]
}

// ==========================================================
// 3. KEUANGAN & TANDA TANGAN DIGITAL
// ==========================================================

Table pengeluaran_riil {
  id bigint [pk, increment]
  agenda_id bigint [not null, ref: > agenda.id]
  tanggal_pengeluaran date [not null]
  jenis_pengeluaran varchar(100) [not null]
  uraian text [not null]
  nominal decimal(15,2) [not null]
  lokasi varchar(255) [null]
  status_verifikasi varchar(30) [not null, default: 'draft', note: 'draft | diajukan | diverifikasi | revisi | ditolak']
  catatan_verifikator text [null]
  created_by bigint [not null, ref: > users.id]
  verified_by bigint [null, ref: > users.id]
  verified_at timestamp [null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table bukti_pengeluaran {
  id bigint [pk, increment]
  pengeluaran_riil_id bigint [not null, ref: > pengeluaran_riil.id]
  nama_file varchar(255) [not null]
  path varchar(255) [not null]
  tipe_file varchar(100) [not null]
  ukuran bigint [not null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table kuitansi {
  id bigint [pk, increment]
  agenda_id bigint [not null, ref: > agenda.id]
  nomor_kuitansi varchar(150) [null]
  tanggal date [not null]
  penerima varchar(150) [not null]
  nominal decimal(15,2) [not null]
  terbilang text [not null]
  keterangan text [null]
  status varchar(30) [not null, default: 'draft', note: 'draft | disetujui | lunas']
  created_by bigint [not null, ref: > users.id]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table tanda_tangan_digital {
  id bigint [pk, increment]
  reference_type varchar(255) [not null, note: 'Polymorphic model, misal App\\Models\\Kuitansi']
  reference_id bigint [not null]
  user_id bigint [not null, ref: > users.id]
  nama_penandatangan varchar(150) [not null]
  jabatan_penandatangan varchar(150) [not null]
  peran_penandatangan varchar(100) [not null]
  signed_at timestamp [not null]
  metode varchar(50) [not null]
  signature_hash varchar(255) [null]
  signature_image_path varchar(255) [null]
  verification_code varchar(100) [unique, not null]
  metadata json [null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

// ==========================================================
// 4. WORKFLOW PERSETUJUAN (APPROVAL)
// ==========================================================

Table approval_flows {
  id bigint [pk, increment]
  modul varchar(100) [unique, not null]
  nama varchar(150) [not null]
  is_active boolean [not null, default: true]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table approval_flow_steps {
  id bigint [pk, increment]
  approval_flow_id bigint [not null, ref: > approval_flows.id]
  urutan int [not null]
  role_penyetuju varchar(50) [not null]
  nama_tahap varchar(150) [not null]
  is_required boolean [not null, default: true]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table approval_histories {
  id bigint [pk, increment]
  modul varchar(100) [not null]
  reference_type varchar(255) [not null, note: 'Polymorphic model, misal App\\Models\\Agenda']
  reference_id bigint [not null]
  status varchar(50) [not null]
  catatan text [null]
  acted_by bigint [null, ref: > users.id]
  acted_at timestamp [not null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

// ==========================================================
// 5. RBAC (ROLE & PERMISSION) & AUDIT
// ==========================================================

Table roles {
  id bigint [pk, increment]
  name varchar(50) [unique, not null]
  label varchar(100) [not null]
  description text [null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table permissions {
  id bigint [pk, increment]
  name varchar(100) [unique, not null]
  label varchar(150) [not null]
  modul varchar(100) [not null]
  description text [null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table role_permissions {
  id bigint [pk, increment]
  role_id bigint [not null, ref: > roles.id]
  permission_id bigint [not null, ref: > permissions.id]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table audit_logs {
  id bigint [pk, increment]
  user_id bigint [null, ref: > users.id]
  modul varchar(100) [not null]
  aksi varchar(50) [not null]
  model_type varchar(255) [not null]
  model_id bigint [null]
  nilai_lama json [null]
  nilai_baru json [null]
  ip_address varchar(45) [null]
  user_agent text [null]
  created_at timestamp [not null]
}

// ==========================================================
// 6. PENGATURAN LAPORAN, NOTIFIKASI & SISTEM
// ==========================================================

Table pengaturan_laporan {
  id bigint [pk, increment]
  nama_penandatangan varchar(150) [not null]
  jabatan_penandatangan varchar(150) [not null]
  tempat_cetak varchar(150) [not null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table notifications {
  id char(36) [pk]
  type varchar(255) [not null]
  notifiable_type varchar(255) [not null]
  notifiable_id bigint [not null]
  data text [not null]
  read_at timestamp [null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table sessions {
  id varchar(255) [pk]
  user_id bigint [null, ref: > users.id]
  ip_address varchar(45) [null]
  user_agent text [null]
  payload longtext [not null]
  last_activity int [not null]
}

Table personal_access_tokens {
  id bigint [pk, increment]
  tokenable_type varchar(255) [not null]
  tokenable_id bigint [not null]
  name text [not null]
  token varchar(64) [unique, not null]
  abilities text [null]
  last_used_at timestamp [null]
  expires_at timestamp [null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

// ==========================================================
// PENGELOMPOKAN VISUAL (TABLE GROUPS)
// ==========================================================

TableGroup master_dan_organisasi {
  users
  tim
  kegiatan
  kecamatan
  jenis_kepentingan
}

TableGroup agenda_dan_cuti {
  agenda
  dokumentasi
  cuti
}

TableGroup keuangan_dan_ttd {
  pengeluaran_riil
  bukti_pengeluaran
  kuitansi
  tanda_tangan_digital
}

TableGroup workflow_persetujuan {
  approval_flows
  approval_flow_steps
  approval_histories
}

TableGroup rbac_dan_audit {
  roles
  permissions
  role_permissions
  audit_logs
}

TableGroup sistem_dan_notifikasi {
  pengaturan_laporan
  notifications
  sessions
  personal_access_tokens
}
```

