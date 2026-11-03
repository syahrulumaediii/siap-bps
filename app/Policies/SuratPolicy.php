<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Surat;
use App\Models\User;

class SuratPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Surat $surat): bool
    {
        return $surat->canBeViewedBy($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin()
            || $user->hasRole([Role::Admin, Role::AdminUmum, Role::Pimpinan, Role::OperatorTim, Role::Pegawai])
            || $user->can('surat.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Surat $surat): bool
    {
        if ($user->isAdmin() || $user->hasRole([Role::Admin, Role::AdminUmum, Role::Pimpinan])) {
            return true;
        }

        if ($surat->created_by === $user->id && in_array($surat->status, [Surat::STATUS_DRAFT, Surat::STATUS_DIAJUKAN], true)) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Surat $surat): bool
    {
        if ($user->isAdmin() || $user->hasRole([Role::Admin, Role::AdminUmum])) {
            return true;
        }

        if ($surat->created_by === $user->id && $surat->status === Surat::STATUS_DRAFT) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create disposition for the letter.
     */
    public function disposisi(User $user, Surat $surat): bool
    {
        return $user->isAdmin()
            || $user->hasRole([Role::Admin, Role::AdminUmum, Role::Pimpinan])
            || $user->can('surat.disposisi');
    }

    /**
     * Determine whether the user can archive the letter.
     */
    public function arsip(User $user, Surat $surat): bool
    {
        return $user->isAdmin()
            || $user->hasRole([Role::Admin, Role::AdminUmum, Role::Pimpinan]);
    }

    /**
     * Determine whether the user can download attachments or main letter file.
     */
    public function downloadFile(User $user, Surat $surat): bool
    {
        return $surat->canBeViewedBy($user);
    }

    /**
     * Determine whether the user can upload or remove attachments.
     */
    public function manageLampiran(User $user, Surat $surat): bool
    {
        if ($user->isAdmin() || $user->hasRole([Role::Admin, Role::AdminUmum])) {
            return true;
        }

        if ($surat->created_by === $user->id && $surat->status !== Surat::STATUS_DIARSIPKAN) {
            return true;
        }

        return false;
    }
}
