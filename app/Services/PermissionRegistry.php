<?php

namespace App\Services;

class PermissionRegistry
{
    /**
     * Supported permissions with their display metadata.
     *
     * @var array<string, array{label: string, modul: string, description: string}>
     */
    private const PERMISSIONS = [
        'master-data.view' => ['label' => 'Melihat master data', 'modul' => 'Master Data', 'description' => 'Melihat data pegawai, tim, kegiatan, kecamatan, dan jenis kepentingan.'],
        'master-data.create' => ['label' => 'Menambah master data', 'modul' => 'Master Data', 'description' => 'Menambah data master.'],
        'master-data.update' => ['label' => 'Mengubah master data', 'modul' => 'Master Data', 'description' => 'Mengubah data master.'],
        'master-data.delete' => ['label' => 'Menghapus master data', 'modul' => 'Master Data', 'description' => 'Menghapus data master yang tidak terpakai.'],

        'kalender.view-own' => ['label' => 'Melihat kalender pribadi', 'modul' => 'Agenda & Kalender', 'description' => 'Melihat kalender agenda kegiatan dan cuti pribadi.'],
        'kalender.view-all' => ['label' => 'Melihat kalender seluruh pegawai', 'modul' => 'Agenda & Kalender', 'description' => 'Melihat kalender agenda dan cuti seluruh pegawai.'],
        'agenda.view-own' => ['label' => 'Melihat agenda sendiri', 'modul' => 'Agenda & Kalender', 'description' => 'Melihat agenda milik sendiri.'],
        'agenda.view-all' => ['label' => 'Melihat seluruh agenda', 'modul' => 'Agenda & Kalender', 'description' => 'Melihat agenda seluruh pegawai.'],
        'agenda.create-own' => ['label' => 'Membuat agenda sendiri', 'modul' => 'Agenda & Kalender', 'description' => 'Membuat agenda untuk diri sendiri.'],
        'agenda.create-all' => ['label' => 'Membuat agenda pegawai', 'modul' => 'Agenda & Kalender', 'description' => 'Membuat agenda untuk pegawai lain.'],
        'agenda.update-own' => ['label' => 'Mengubah agenda sendiri', 'modul' => 'Agenda & Kalender', 'description' => 'Mengubah agenda milik sendiri.'],
        'agenda.update-all' => ['label' => 'Mengubah seluruh agenda', 'modul' => 'Agenda & Kalender', 'description' => 'Mengubah agenda seluruh pegawai.'],
        'agenda.delete-own' => ['label' => 'Menghapus agenda sendiri', 'modul' => 'Agenda & Kalender', 'description' => 'Menghapus agenda milik sendiri.'],
        'agenda.delete-all' => ['label' => 'Menghapus seluruh agenda', 'modul' => 'Agenda & Kalender', 'description' => 'Menghapus agenda seluruh pegawai.'],
        'agenda.verify' => ['label' => 'Memverifikasi agenda', 'modul' => 'Agenda & Kalender', 'description' => 'Memeriksa kelengkapan agenda.'],
        'agenda.approve' => ['label' => 'Menyetujui agenda', 'modul' => 'Agenda & Kalender', 'description' => 'Menyetujui agenda yang diajukan.'],
        'surat-tugas.view' => ['label' => 'Mencari arsip surat tugas', 'modul' => 'Agenda & Kalender', 'description' => 'Mengambil dan mencari nomor surat tugas dari integrasi Arsip Surat (SI-TERBIT) / Google Sheets.'],
        'dokumentasi.manage-own' => ['label' => 'Mengelola dokumentasi sendiri', 'modul' => 'Agenda & Kalender', 'description' => 'Mengunggah dan menghapus dokumentasi pada agenda milik sendiri.'],
        'dokumentasi.manage-all' => ['label' => 'Mengelola seluruh dokumentasi', 'modul' => 'Agenda & Kalender', 'description' => 'Mengunggah dan menghapus dokumentasi pada seluruh agenda pegawai.'],

        'cuti.view-own' => ['label' => 'Melihat cuti sendiri', 'modul' => 'Cuti & Tim', 'description' => 'Melihat riwayat pengajuan cuti pribadi.'],
        'cuti.create-own' => ['label' => 'Mengajukan cuti sendiri', 'modul' => 'Cuti & Tim', 'description' => 'Mengajukan permohonan cuti pribadi.'],
        'cuti.delete-own' => ['label' => 'Membatalkan cuti sendiri', 'modul' => 'Cuti & Tim', 'description' => 'Menghapus atau membatalkan pengajuan cuti pribadi yang masih menunggu.'],
        'cuti.view-all' => ['label' => 'Melihat seluruh data cuti', 'modul' => 'Cuti & Tim', 'description' => 'Melihat data cuti seluruh pegawai.'],
        'cuti.manage' => ['label' => 'Mengelola data cuti', 'modul' => 'Cuti & Tim', 'description' => 'Menambah, mengubah, dan menghapus data cuti pegawai.'],
        'cuti.approve' => ['label' => 'Menyetujui/menolak cuti', 'modul' => 'Cuti & Tim', 'description' => 'Menyetujui atau menolak pengajuan cuti pegawai (Pimpinan / Kepala Tim).'],
        'tim.view-own' => ['label' => 'Melihat anggota tim saya', 'modul' => 'Cuti & Tim', 'description' => 'Melihat daftar dan agenda anggota tim yang dipimpin (Kepala Tim).'],

        'pengeluaran.create' => ['label' => 'Membuat pengeluaran', 'modul' => 'Keuangan', 'description' => 'Mencatat pengeluaran riil.'],
        'pengeluaran.view-own' => ['label' => 'Melihat pengeluaran sendiri', 'modul' => 'Keuangan', 'description' => 'Melihat pengeluaran milik sendiri.'],
        'pengeluaran.view-all' => ['label' => 'Melihat seluruh pengeluaran', 'modul' => 'Keuangan', 'description' => 'Melihat pengeluaran seluruh pegawai.'],
        'pengeluaran.update-own' => ['label' => 'Mengubah pengeluaran sendiri', 'modul' => 'Keuangan', 'description' => 'Mengubah pengeluaran milik sendiri.'],
        'pengeluaran.delete-own' => ['label' => 'Menghapus pengeluaran sendiri', 'modul' => 'Keuangan', 'description' => 'Menghapus pengeluaran riil dan bukti milik sendiri.'],
        'pengeluaran.verify' => ['label' => 'Memverifikasi pengeluaran', 'modul' => 'Keuangan', 'description' => 'Memeriksa pengeluaran riil pegawai.'],
        'pengeluaran.approve' => ['label' => 'Menyetujui pengeluaran', 'modul' => 'Keuangan', 'description' => 'Menyetujui pengeluaran riil pegawai.'],
        'kuitansi.create' => ['label' => 'Membuat kuitansi', 'modul' => 'Keuangan', 'description' => 'Membuat kuitansi pembayaran perjalanan dinas.'],
        'kuitansi.update-own' => ['label' => 'Mengubah kuitansi sendiri', 'modul' => 'Keuangan', 'description' => 'Mengubah kuitansi milik sendiri.'],
        'kuitansi.delete-own' => ['label' => 'Menghapus kuitansi sendiri', 'modul' => 'Keuangan', 'description' => 'Menghapus kuitansi milik sendiri.'],
        'kuitansi.sign' => ['label' => 'Menandatangani kuitansi', 'modul' => 'Keuangan', 'description' => 'Menandatangani kuitansi secara digital.'],

        'laporan.download-own' => ['label' => 'Mengunduh laporan sendiri', 'modul' => 'Laporan', 'description' => 'Mengunduh laporan Word/PDF milik sendiri.'],
        'laporan.download-all' => ['label' => 'Mengunduh seluruh laporan', 'modul' => 'Laporan', 'description' => 'Mengunduh laporan Word/PDF seluruh pegawai.'],
        'laporan.configure' => ['label' => 'Mengatur template & penanda tangan laporan', 'modul' => 'Laporan', 'description' => 'Mengubah pengaturan laporan dan template Word kegiatan/translok.'],
        'rekap.view' => ['label' => 'Melihat rekap', 'modul' => 'Laporan', 'description' => 'Melihat halaman rekap kegiatan, pegawai, periode, tujuan, dan jenis kepentingan.'],
        'rekap.export' => ['label' => 'Mengekspor rekap', 'modul' => 'Laporan', 'description' => 'Mengekspor rekap ke Word, PDF, dan Excel.'],

        'approval.view' => ['label' => 'Melihat persetujuan', 'modul' => 'Persetujuan', 'description' => 'Melihat riwayat dan antrean persetujuan.'],
        'approval.configure' => ['label' => 'Mengatur alur persetujuan', 'modul' => 'Persetujuan', 'description' => 'Mengubah alur persetujuan.'],
        'audit.view' => ['label' => 'Melihat audit log', 'modul' => 'Audit', 'description' => 'Melihat riwayat perubahan data.'],
        'role.manage' => ['label' => 'Mengelola role', 'modul' => 'Akses', 'description' => 'Mengatur role dan permission.'],
        'permission.manage' => ['label' => 'Mengelola permission', 'modul' => 'Akses', 'description' => 'Melihat daftar permission.'],
    ];

    /**
     * Get all permission metadata.
     *
     * @return array<string, array{label: string, modul: string, description: string}>
     */
    public static function all(): array
    {
        return self::PERMISSIONS;
    }

    /**
     * Get all permission names.
     *
     * @return array<int, string>
     */
    public static function allNames(): array
    {
        return array_keys(self::PERMISSIONS);
    }

    /**
     * Group permissions by module.
     *
     * @return array<string, array<string, array{label: string, modul: string, description: string}>>
     */
    public static function grouped(): array
    {
        $grouped = [];

        foreach (self::PERMISSIONS as $name => $metadata) {
            $grouped[$metadata['modul']][$name] = $metadata;
        }

        return $grouped;
    }

    /**
     * Get a permission label.
     */
    public static function label(string $name): string
    {
        return self::PERMISSIONS[$name]['label'] ?? $name;
    }
}
