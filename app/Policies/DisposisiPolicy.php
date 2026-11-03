<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Disposisi;
use App\Models\User;

class DisposisiPolicy
{
    /**
     * Determine whether the user can view any dispositions.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the disposition.
     */
    public function view(User $user, Disposisi $disposisi): bool
    {
        if ($user->isAdmin() || $user->hasRole([Role::Admin, Role::AdminUmum, Role::Pimpinan])) {
            return true;
        }

        return $disposisi->dari_user_id === $user->id || $disposisi->kepada_user_id === $user->id;
    }

    /**
     * Determine whether the user can create dispositions.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin()
            || $user->hasRole([Role::Admin, Role::AdminUmum, Role::Pimpinan])
            || $user->can('surat.disposisi');
    }

    /**
     * Determine whether the recipient can update the disposition status.
     */
    public function updateStatus(User $user, Disposisi $disposisi): bool
    {
        return $disposisi->kepada_user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the disposition.
     */
    public function delete(User $user, Disposisi $disposisi): bool
    {
        if ($user->isAdmin() || $user->hasRole([Role::Admin, Role::AdminUmum])) {
            return true;
        }

        if ($disposisi->dari_user_id === $user->id && $disposisi->status === Disposisi::STATUS_BARU) {
            return true;
        }

        return false;
    }
}
