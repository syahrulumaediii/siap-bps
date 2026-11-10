<?php

namespace App\Enums;

use App\Services\PermissionRegistry;

enum Role: string
{
    case Admin = 'admin';
    case Pimpinan = 'pimpinan';
    case Pegawai = 'pegawai';

    /**
     * Get the human-readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Pimpinan => 'Pimpinan',
            self::Pegawai => 'Pegawai',
        };
    }

    /**
     * Determine whether the role belongs to the general administration area.
     */
    public function isAdminArea(): bool
    {
        return $this === self::Admin;
    }

    /**
     * Determine whether the role uses the approval/verification panel.
     */
    public function isPanelArea(): bool
    {
        return $this === self::Pimpinan;
    }

    /**
     * Determine whether the role works with personal schedules.
     */
    public function isPersonalArea(): bool
    {
        return $this === self::Pegawai;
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
            self::Pimpinan => [
                'agenda.view-all',
                'agenda.approve',
                'sppd.view-all',
                'sppd.approve',
                'sppd.sign',
                'laporan.download-all',
                'rekap.view',
                'approval.view',
                'kuitansi.sign',
                'pengeluaran.view-all',
                'pengeluaran.verify',
                'pengeluaran.approve',
            ],
            self::Pegawai => [
                'agenda.view-own',
                'agenda.create-own',
                'agenda.update-own',
                'agenda.delete-own',
                'sppd.create',
                'sppd.view-own',
                'sppd.update-own',
                'sppd.submit',
                'pengeluaran.create',
                'pengeluaran.view-own',
                'pengeluaran.update-own',
                'laporan.download-own',
            ],
        };
    }
}
