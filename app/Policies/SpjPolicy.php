<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Spj;
use App\Models\User;

class SpjPolicy
{
    /**
     * Tentukan apakah pengguna dapat melihat daftar SPJ.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Tentukan apakah pengguna dapat melihat detail SPJ.
     * Pegawai hanya dapat melihat SPJ miliknya atau SPJ yang terkait agenda/SPPD miliknya.
     */
    public function view(User $user, Spj $spj): bool
    {
        if ($user->hasRole(Role::Admin) || $user->hasPermission('spj.view-all')) {
            return true;
        }

        if (in_array($user->role, [Role::AdminKeuangan, Role::AdminUmum, Role::Verifikator, Role::Pimpinan], true)) {
            return true;
        }

        return $spj->created_by === $user->id
            || (int) $spj->agenda->user_id === $user->id
            || ((int) $spj->sppd?->user_id === $user->id);
    }

    /**
     * Tentukan apakah pengguna dapat membuat SPJ baru.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('spj.create')
            || in_array($user->role, [Role::Pegawai, Role::OperatorTim, Role::Admin, Role::AdminKeuangan, Role::AdminUmum], true);
    }

    /**
     * Tentukan apakah pengguna dapat menyunting SPJ.
     * Hanya saat berstatus draft atau perlu_revisi.
     */
    public function update(User $user, Spj $spj): bool
    {
        if ($user->hasRole(Role::Admin) || $user->hasRole(Role::AdminKeuangan)) {
            return true;
        }

        if (! $spj->isBisaDiedit()) {
            return false;
        }

        return $spj->created_by === $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat menghapus SPJ.
     * Hanya saat status draft.
     */
    public function delete(User $user, Spj $spj): bool
    {
        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        return $spj->status === Spj::STATUS_DRAFT && $spj->created_by === $user->id;
    }

    /**
     * Tentukan apakah pengguna dapat mengajukan SPJ.
     */
    public function submit(User $user, Spj $spj): bool
    {
        if (! $spj->isBisaDiedit()) {
            return false;
        }

        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        return $spj->created_by === $user->id && $user->hasPermission('spj.submit');
    }

    /**
     * Tentukan apakah pengguna dapat memverifikasi atau meminta revisi kelengkapan dokumen SPJ.
     */
    public function verify(User $user, Spj $spj): bool
    {
        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        // Konflik kepentingan: pegawai dilarang memverifikasi dokumen miliknya sendiri
        if ($spj->created_by === $user->id) {
            return false;
        }

        return $user->hasPermission('spj.verify')
            || in_array($user->role, [Role::Verifikator, Role::AdminKeuangan, Role::Pimpinan], true);
    }

    /**
     * Tentukan apakah pengguna dapat menyetujui SPJ.
     */
    public function approve(User $user, Spj $spj): bool
    {
        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        if ($spj->created_by === $user->id) {
            return false;
        }

        return $user->hasPermission('spj.approve')
            || in_array($user->role, [Role::Pimpinan, Role::AdminKeuangan], true);
    }

    /**
     * Tentukan apakah pengguna dapat memproses dan mencairkan pembayaran SPJ.
     */
    public function disburse(User $user, Spj $spj): bool
    {
        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        return $user->hasPermission('spj.mark-paid')
            || $user->hasRole(Role::AdminKeuangan);
    }

    /**
     * Tentukan apakah pengguna dapat mengunduh berkas dokumen SPJ privat.
     */
    public function downloadDokumen(User $user, Spj $spj): bool
    {
        return $this->view($user, $spj);
    }
}
