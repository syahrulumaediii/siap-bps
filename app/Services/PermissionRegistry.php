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

        'agenda.view-own' => ['label' => 'Melihat agenda sendiri', 'modul' => 'Agenda', 'description' => 'Melihat agenda milik sendiri.'],
        'agenda.view-all' => ['label' => 'Melihat seluruh agenda', 'modul' => 'Agenda', 'description' => 'Melihat agenda seluruh pegawai.'],
        'agenda.create-own' => ['label' => 'Membuat agenda sendiri', 'modul' => 'Agenda', 'description' => 'Membuat agenda untuk diri sendiri.'],
        'agenda.create-all' => ['label' => 'Membuat agenda pegawai', 'modul' => 'Agenda', 'description' => 'Membuat agenda untuk pegawai lain.'],
        'agenda.update-own' => ['label' => 'Mengubah agenda sendiri', 'modul' => 'Agenda', 'description' => 'Mengubah agenda milik sendiri.'],
        'agenda.update-all' => ['label' => 'Mengubah seluruh agenda', 'modul' => 'Agenda', 'description' => 'Mengubah agenda seluruh pegawai.'],
        'agenda.delete-own' => ['label' => 'Menghapus agenda sendiri', 'modul' => 'Agenda', 'description' => 'Menghapus agenda milik sendiri.'],
        'agenda.delete-all' => ['label' => 'Menghapus seluruh agenda', 'modul' => 'Agenda', 'description' => 'Menghapus agenda seluruh pegawai.'],
        'agenda.verify' => ['label' => 'Memverifikasi agenda', 'modul' => 'Agenda', 'description' => 'Memeriksa kelengkapan agenda.'],
        'agenda.approve' => ['label' => 'Menyetujui agenda', 'modul' => 'Agenda', 'description' => 'Menyetujui agenda yang diajukan.'],

        'sppd.create' => ['label' => 'Membuat SPPD', 'modul' => 'SPPD', 'description' => 'Membuat dokumen SPPD.'],
        'sppd.view-own' => ['label' => 'Melihat SPPD sendiri', 'modul' => 'SPPD', 'description' => 'Melihat SPPD milik sendiri.'],
        'sppd.view-all' => ['label' => 'Melihat seluruh SPPD', 'modul' => 'SPPD', 'description' => 'Melihat SPPD seluruh pegawai.'],
        'sppd.update-own' => ['label' => 'Mengubah SPPD sendiri', 'modul' => 'SPPD', 'description' => 'Mengubah SPPD milik sendiri.'],
        'sppd.update-all' => ['label' => 'Mengubah seluruh SPPD', 'modul' => 'SPPD', 'description' => 'Mengubah SPPD seluruh pegawai.'],
        'sppd.submit' => ['label' => 'Mengajukan SPPD', 'modul' => 'SPPD', 'description' => 'Mengajukan SPPD untuk diperiksa.'],
        'sppd.verify' => ['label' => 'Memverifikasi SPPD', 'modul' => 'SPPD', 'description' => 'Memeriksa kelengkapan SPPD.'],
        'sppd.approve' => ['label' => 'Menyetujui SPPD', 'modul' => 'SPPD', 'description' => 'Menyetujui SPPD.'],
        'sppd.reject' => ['label' => 'Menolak SPPD', 'modul' => 'SPPD', 'description' => 'Menolak SPPD.'],
        'sppd.sign' => ['label' => 'Menandatangani SPPD', 'modul' => 'SPPD', 'description' => 'Menandatangani SPPD secara digital.'],

        'spj.create' => ['label' => 'Membuat SPJ', 'modul' => 'SPJ', 'description' => 'Membuat dokumen SPJ.'],
        'spj.view-own' => ['label' => 'Melihat SPJ sendiri', 'modul' => 'SPJ', 'description' => 'Melihat SPJ milik sendiri.'],
        'spj.view-all' => ['label' => 'Melihat seluruh SPJ', 'modul' => 'SPJ', 'description' => 'Melihat SPJ seluruh pegawai.'],
        'spj.submit' => ['label' => 'Mengajukan SPJ', 'modul' => 'SPJ', 'description' => 'Mengajukan SPJ untuk diperiksa.'],
        'spj.verify' => ['label' => 'Memverifikasi SPJ', 'modul' => 'SPJ', 'description' => 'Memeriksa kelengkapan SPJ.'],
        'spj.approve' => ['label' => 'Menyetujui SPJ', 'modul' => 'SPJ', 'description' => 'Menyetujui SPJ.'],
        'spj.sign' => ['label' => 'Menandatangani SPJ', 'modul' => 'SPJ', 'description' => 'Menandatangani SPJ secara digital.'],
        'spj.mark-paid' => ['label' => 'Menandai SPJ cair', 'modul' => 'SPJ', 'description' => 'Menandai SPJ sudah dicairkan.'],
        'spj.return-for-revision' => ['label' => 'Mengembalikan SPJ untuk revisi', 'modul' => 'SPJ', 'description' => 'Mengembalikan SPJ kepada pegawai untuk diperbaiki.'],

        'surat.create' => ['label' => 'Membuat surat', 'modul' => 'Surat', 'description' => 'Membuat surat keluar.'],
        'surat.view-own' => ['label' => 'Melihat surat sendiri', 'modul' => 'Surat', 'description' => 'Melihat surat milik sendiri.'],
        'surat.view-all' => ['label' => 'Melihat seluruh surat', 'modul' => 'Surat', 'description' => 'Melihat seluruh surat.'],
        'surat.update' => ['label' => 'Mengubah surat', 'modul' => 'Surat', 'description' => 'Mengubah data surat.'],
        'surat.disposisi' => ['label' => 'Mendisposisikan surat', 'modul' => 'Surat', 'description' => 'Membuat disposisi surat.'],
        'surat.approve' => ['label' => 'Menyetujui surat', 'modul' => 'Surat', 'description' => 'Menyetujui surat.'],
        'surat.sign' => ['label' => 'Menandatangani surat', 'modul' => 'Surat', 'description' => 'Menandatangani surat secara digital.'],

        'pengeluaran.create' => ['label' => 'Membuat pengeluaran', 'modul' => 'Keuangan', 'description' => 'Mencatat pengeluaran riil.'],
        'pengeluaran.view-own' => ['label' => 'Melihat pengeluaran sendiri', 'modul' => 'Keuangan', 'description' => 'Melihat pengeluaran milik sendiri.'],
        'pengeluaran.view-all' => ['label' => 'Melihat seluruh pengeluaran', 'modul' => 'Keuangan', 'description' => 'Melihat pengeluaran seluruh pegawai.'],
        'pengeluaran.update-own' => ['label' => 'Mengubah pengeluaran sendiri', 'modul' => 'Keuangan', 'description' => 'Mengubah pengeluaran milik sendiri.'],
        'pengeluaran.verify' => ['label' => 'Memverifikasi pengeluaran', 'modul' => 'Keuangan', 'description' => 'Memeriksa pengeluaran.'],
        'pengeluaran.approve' => ['label' => 'Menyetujui pengeluaran', 'modul' => 'Keuangan', 'description' => 'Menyetujui pengeluaran.'],
        'kuitansi.sign' => ['label' => 'Menandatangani kuitansi', 'modul' => 'Keuangan', 'description' => 'Menandatangani kuitansi secara digital.'],

        'laporan.download-own' => ['label' => 'Mengunduh laporan sendiri', 'modul' => 'Laporan', 'description' => 'Mengunduh laporan milik sendiri.'],
        'laporan.download-all' => ['label' => 'Mengunduh seluruh laporan', 'modul' => 'Laporan', 'description' => 'Mengunduh laporan seluruh pegawai.'],
        'rekap.view' => ['label' => 'Melihat rekap', 'modul' => 'Laporan', 'description' => 'Melihat halaman rekap.'],
        'rekap.export' => ['label' => 'Mengekspor rekap', 'modul' => 'Laporan', 'description' => 'Mengekspor rekap.'],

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
