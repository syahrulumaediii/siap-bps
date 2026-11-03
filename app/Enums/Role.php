<?php

namespace App\Enums;

use App\Services\PermissionRegistry;

enum Role: string
{
    case Admin = 'admin';
    case AdminUmum = 'admin_umum';
    case AdminKeuangan = 'admin_keuangan';
    case Pimpinan = 'pimpinan';
    case Verifikator = 'verifikator';
    case OperatorTim = 'operator_tim';
    case Pegawai = 'pegawai';

    /**
     * Get the human-readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::AdminUmum => 'Administrator Umum',
            self::AdminKeuangan => 'Administrator Keuangan',
            self::Pimpinan => 'Pimpinan',
            self::Verifikator => 'Verifikator',
            self::OperatorTim => 'Operator Tim',
            self::Pegawai => 'Pegawai',
        };
    }

    /**
     * Determine whether the role belongs to the general administration area.
     */
    public function isAdminArea(): bool
    {
        return in_array($this, [self::Admin, self::AdminUmum], true);
    }

    /**
     * Determine whether the role uses the approval/verification panel.
     */
    public function isPanelArea(): bool
    {
        return in_array($this, [
            self::AdminKeuangan,
            self::Pimpinan,
            self::Verifikator,
        ], true);
    }

    /**
     * Determine whether the role works with personal schedules.
     */
    public function isPersonalArea(): bool
    {
        return in_array($this, [self::Pegawai, self::OperatorTim], true);
    }

    /**
     * Get the dashboard route name for the role.
     */
    public function dashboardRoute(): string
    {
        return match (true) {
            $this->isAdminArea() => 'admin.dashboard',
            $this->isPanelArea() => 'panel.dashboard',
            default => 'dashboard',
        };
    }

    /**
     * Get the default permission names for the role.
     *
     * @return array<int, string>
     */
    public function defaultPermissions(): array
    {
        return match ($this) {
            self::Admin => PermissionRegistry::allNames(),
            self::AdminUmum => [
                'master-data.view', 'master-data.create', 'master-data.update', 'master-data.delete',
                'agenda.view-all', 'agenda.create-all', 'agenda.update-all', 'agenda.delete-all',
                'sppd.create', 'sppd.view-all', 'sppd.update-all', 'sppd.submit', 'sppd.verify', 'sppd.sign',
                'spj.create', 'spj.view-all', 'spj.submit', 'spj.verify', 'spj.sign',
                'surat.create', 'surat.view-all', 'surat.update', 'surat.disposisi', 'surat.sign',
                'laporan.download-all', 'rekap.view', 'rekap.export',
                'pengeluaran.create', 'pengeluaran.update-own', 'pengeluaran.view-all', 'kuitansi.sign',
                'approval.view', 'approval.configure', 'audit.view',
            ],
            self::AdminKeuangan => [
                'sppd.view-all', 'spj.view-all', 'spj.verify', 'spj.sign', 'spj.mark-paid',
                'pengeluaran.create', 'pengeluaran.update-own', 'pengeluaran.verify',
                'pengeluaran.approve', 'pengeluaran.view-all', 'kuitansi.sign',
                'laporan.download-all', 'rekap.view', 'rekap.export',
                'approval.view',
            ],
            self::Pimpinan => [
                'agenda.view-all', 'agenda.approve', 'sppd.view-all', 'sppd.approve', 'sppd.sign',
                'spj.view-all', 'spj.approve', 'spj.sign', 'surat.view-all', 'surat.approve',
                'surat.sign', 'surat.disposisi', 'laporan.download-all', 'rekap.view', 'approval.view',
                'kuitansi.sign',
            ],
            self::Verifikator => [
                'agenda.view-all', 'agenda.verify', 'sppd.view-all', 'sppd.verify',
                'spj.view-all', 'spj.verify', 'spj.return-for-revision',
                'pengeluaran.view-all', 'pengeluaran.verify', 'surat.view-all', 'laporan.download-all',
                'rekap.view', 'approval.view',
            ],
            self::OperatorTim => [
                'agenda.view-own', 'agenda.create-own', 'agenda.update-own', 'agenda.delete-own',
                'sppd.create', 'sppd.view-own', 'sppd.update-own', 'sppd.submit',
                'pengeluaran.create', 'pengeluaran.view-own', 'pengeluaran.update-own',
                'spj.create', 'spj.view-own', 'spj.submit',
                'surat.create', 'surat.view-own', 'laporan.download-own',
            ],
            self::Pegawai => [
                'agenda.view-own', 'agenda.create-own', 'agenda.update-own', 'agenda.delete-own',
                'sppd.create', 'sppd.view-own', 'sppd.update-own', 'sppd.submit',
                'pengeluaran.create', 'pengeluaran.view-own', 'pengeluaran.update-own',
                'spj.create', 'spj.view-own', 'spj.submit', 'surat.create', 'surat.view-own',
                'laporan.download-own',
            ],
        };
    }
}
