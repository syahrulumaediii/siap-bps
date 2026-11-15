<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\PengeluaranRiil;
use App\Models\User;

class PengeluaranRiilPolicy
{
    /**
     * Tentukan apakah pengguna dapat melihat daftar pengeluaran riil suatu Agenda/SPPD.
     */
    public function viewAny(User $user, object $target): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin() || $user->hasRole(Role::Pimpinan) || $user->hasPermission('pengeluaran.view-all')) {
            return true;
        }

        $ownerId = $target->user_id ?? null;

        return (int) $ownerId === (int) $user->id && $user->hasPermission('pengeluaran.view-own');
    }

    /**
     * Tentukan apakah pengguna dapat melihat detail pengeluaran riil.
     */
    public function view(User $user, PengeluaranRiil $pengeluaran): bool
    {
        $target = $pengeluaran->agenda;
        return $target ? $this->viewAny($user, $target) : true;
    }

    /**
     * Tentukan apakah pengguna dapat menambah pengeluaran riil untuk Agenda/SPPD tertentu.
     */
    public function create(User $user, object $target): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        if (! $user->hasPermission('pengeluaran.create')) {
            return false;
        }

        $ownerId = $target->user_id ?? null;

        return (int) $ownerId === (int) $user->id;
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

        $ownerId = $pengeluaran->agenda?->user_id;

        return (int) $ownerId === (int) $user->id && $user->hasPermission('pengeluaran.update-own');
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

        $ownerId = $pengeluaran->agenda?->user_id;

        return (int) $ownerId === (int) $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat memverifikasi, menyetujui, atau meminta revisi pengeluaran.
     */
    public function verify(User $user, PengeluaranRiil $pengeluaran): bool
    {
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        $ownerId = $pengeluaran->agenda?->user_id;

        if ($user->hasRole(Role::Pegawai) || (int) $ownerId === (int) $user->id) {
            return false;
        }

        return $user->hasRole(Role::Pimpinan)
            || $user->hasPermission('pengeluaran.verify')
            || $user->hasPermission('pengeluaran.approve');
    }
}
