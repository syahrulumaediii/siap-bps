<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\PengeluaranRiil;
use App\Models\Sppd;
use App\Models\User;

class PengeluaranRiilPolicy
{
    /**
     * Tentukan apakah pengguna dapat melihat daftar pengeluaran riil suatu SPPD.
     */
    public function viewAny(User $user, Sppd $sppd): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin() || $user->hasRole(Role::Pimpinan) || $user->hasPermission('pengeluaran.view-all')) {
            return true;
        }

        return (int) $sppd->user_id === (int) $user->id && $user->hasPermission('pengeluaran.view-own');
    }

    /**
     * Tentukan apakah pengguna dapat melihat detail pengeluaran riil.
     */
    public function view(User $user, PengeluaranRiil $pengeluaran): bool
    {
        return $this->viewAny($user, $pengeluaran->sppd);
    }

    /**
     * Tentukan apakah pengguna dapat menambah pengeluaran riil untuk SPPD tertentu.
     */
    public function create(User $user, Sppd $sppd): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        if (! $user->hasPermission('pengeluaran.create')) {
            return false;
        }

        return (int) $sppd->user_id === (int) $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat memperbarui data pengeluaran riil.
     * Aturan bisnis: Data yang sudah disetujui tidak boleh diubah pegawai tanpa dikembalikan ke status revisi.
     */
    public function update(User $user, PengeluaranRiil $pengeluaran): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        if (! $pengeluaran->isBisaDieditOlehPegawai()) {
            return false;
        }

        return (int) $pengeluaran->sppd->user_id === (int) $user->id && $user->hasPermission('pengeluaran.update-own');
    }

    /**
     * Tentukan apakah pengguna dapat menghapus data pengeluaran riil.
     */
    public function delete(User $user, PengeluaranRiil $pengeluaran): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        if (! $pengeluaran->isBisaDieditOlehPegawai()) {
            return false;
        }

        return (int) $pengeluaran->sppd->user_id === (int) $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat memverifikasi, menyetujui, atau meminta revisi pengeluaran.
     * Aturan:
     * - Administrator & SuperAdmin memiliki akses penuh untuk memverifikasi semua pengeluaran.
     * - Pimpinan (atau pemegang izin pengeluaran.verify / pengeluaran.approve) dapat memverifikasi pengeluaran pegawai.
     * - Pegawai tidak dapat memverifikasi pengeluaran.
     */
    public function verify(User $user, PengeluaranRiil $pengeluaran): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasRole(Role::Pegawai) || (int) $pengeluaran->sppd->user_id === (int) $user->id) {
            return false;
        }

        return $user->hasRole(Role::Pimpinan)
            || $user->hasPermission('pengeluaran.verify')
            || $user->hasPermission('pengeluaran.approve');
    }
}
