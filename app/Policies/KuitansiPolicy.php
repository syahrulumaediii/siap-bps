<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Kuitansi;
use App\Models\Sppd;
use App\Models\User;

class KuitansiPolicy
{
    /**
     * Tentukan apakah pengguna dapat melihat daftar kuitansi pada suatu SPPD.
     */
    public function viewAny(User $user, Sppd $sppd): bool
    {
        if ($user->hasRole(Role::Admin) || $user->hasPermission('pengeluaran.view-all')) {
            return true;
        }

        if (in_array($user->role, [Role::AdminUmum, Role::AdminKeuangan, Role::Verifikator, Role::Pimpinan], true)) {
            return true;
        }

        return $sppd->user_id === $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat melihat detail kuitansi.
     */
    public function view(User $user, Kuitansi $kuitansi): bool
    {
        return $this->viewAny($user, $kuitansi->sppd);
    }

    /**
     * Tentukan apakah pengguna dapat membuat kuitansi.
     */
    public function create(User $user, Sppd $sppd): bool
    {
        if ($user->hasRole(Role::Admin) || $user->hasRole(Role::AdminUmum) || $user->hasRole(Role::AdminKeuangan)) {
            return true;
        }

        return $sppd->user_id === $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat memperbarui kuitansi.
     */
    public function update(User $user, Kuitansi $kuitansi): bool
    {
        if ($user->hasRole(Role::Admin) || $user->hasRole(Role::AdminKeuangan) || $user->hasRole(Role::AdminUmum)) {
            return true;
        }

        return $kuitansi->sppd->user_id === $user->id && $kuitansi->status === Kuitansi::STATUS_DRAFT;
    }

    /**
     * Tentukan apakah pengguna dapat menghapus kuitansi.
     */
    public function delete(User $user, Kuitansi $kuitansi): bool
    {
        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        return $kuitansi->sppd->user_id === $user->id && $kuitansi->status === Kuitansi::STATUS_DRAFT;
    }
}
