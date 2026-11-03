<?php

namespace App\Policies;

use App\Models\Agenda;
use App\Models\User;

class AgendaPolicy
{
    /**
     * Admin dapat melihat seluruh agenda; pegawai hanya daftar miliknya.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the agenda.
     */
    public function view(User $user, Agenda $agenda): bool
    {
        return $user->isAdmin()
            || (int) $agenda->user_id === $user->getKey()
            || $user->can('agenda.view-all');
    }

    /**
     * Determine whether the user can create an agenda.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the agenda.
     */
    public function update(User $user, Agenda $agenda): bool
    {
        return $user->isAdmin() || (int) $agenda->user_id === $user->getKey();
    }

    /**
     * Determine whether the user can delete the agenda.
     */
    public function delete(User $user, Agenda $agenda): bool
    {
        return $user->isAdmin() || (int) $agenda->user_id === $user->getKey();
    }
}
