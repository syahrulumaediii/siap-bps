<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Kuitansi;
use App\Models\User;

class KuitansiPolicy
{
    /**
     * Tentukan apakah pengguna dapat melihat daftar kuitansi pada suatu Agenda/SPPD.
     */
    public function viewAny(User $user, object $target): bool
    {
        if ($user->hasRole(Role::Admin) || $user->hasPermission('pengeluaran.view-all')) {
            return true;
        }

        if (in_array($user->role, [Role::Admin, Role::Pimpinan], true)) {
            return true;
        }

        $ownerId = $target->user_id ?? null;

        return (int) $ownerId === (int) $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat melihat detail kuitansi.
     */
    public function view(User $user, Kuitansi $kuitansi): bool
    {
        $target = $kuitansi->agenda;
        return $target ? $this->viewAny($user, $target) : true;
    }

    /**
     * Tentukan apakah pengguna dapat membuat kuitansi.
     */
    public function create(User $user, object $target): bool
    {
        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        $ownerId = $target->user_id ?? null;

        return (int) $ownerId === (int) $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat memperbarui kuitansi.
     */
    public function update(User $user, Kuitansi $kuitansi): bool
    {
        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        $ownerId = $kuitansi->agenda?->user_id;

        return (int) $ownerId === (int) $user->id && $kuitansi->status === Kuitansi::STATUS_DRAFT;
    }

    /**
     * Tentukan apakah pengguna dapat menghapus kuitansi.
     */
    public function delete(User $user, Kuitansi $kuitansi): bool
    {
        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        $ownerId = $kuitansi->agenda?->user_id;

        return (int) $ownerId === (int) $user->id && $kuitansi->status === Kuitansi::STATUS_DRAFT;
    }
}
