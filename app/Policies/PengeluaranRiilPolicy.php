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
        if ($user->hasRole(Role::Admin) || $user->hasPermission('pengeluaran.view-all')) {
            return true;
        }

        if (in_array($user->role, [Role::AdminUmum, Role::AdminKeuangan, Role::Verifikator, Role::Pimpinan], true)) {
            return true;
        }

        return $sppd->user_id === $user->id && $user->hasPermission('pengeluaran.view-own');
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
        if (! $user->hasPermission('pengeluaran.create')) {
            return false;
        }

        if ($user->hasRole(Role::Admin) || $user->hasRole(Role::AdminUmum) || $user->hasRole(Role::AdminKeuangan)) {
            return true;
        }

        return $sppd->user_id === $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat memperbarui data pengeluaran riil.
     * Aturan bisnis: Data yang sudah disetujui tidak boleh diubah pegawai tanpa dikembalikan ke status revisi.
     */
    public function update(User $user, PengeluaranRiil $pengeluaran): bool
    {
        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        if (! $pengeluaran->isBisaDieditOlehPegawai()) {
            return false;
        }

        if ($pengeluaran->sppd->user_id === $user->id && $user->hasPermission('pengeluaran.update-own')) {
            return true;
        }

        return $user->hasRole(Role::AdminKeuangan) || $user->hasRole(Role::AdminUmum);
    }

    /**
     * Tentukan apakah pengguna dapat menghapus data pengeluaran riil.
     */
    public function delete(User $user, PengeluaranRiil $pengeluaran): bool
    {
        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        if (! $pengeluaran->isBisaDieditOlehPegawai()) {
            return false;
        }

        return $pengeluaran->sppd->user_id === $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat memverifikasi, menyetujui, atau meminta revisi pengeluaran.
     * Aturan: Pegawai tidak dapat menyetujui / memverifikasi pengeluaran milik sendiri.
     */
    public function verify(User $user, PengeluaranRiil $pengeluaran): bool
    {
        if ($pengeluaran->sppd->user_id === $user->id) {
            return false;
        }

        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        return $user->hasPermission('pengeluaran.verify')
            || $user->hasPermission('pengeluaran.approve')
            || in_array($user->role, [Role::Verifikator, Role::AdminKeuangan, Role::Pimpinan], true);
    }
}
