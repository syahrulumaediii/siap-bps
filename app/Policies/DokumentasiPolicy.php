<?php

namespace App\Policies;

use App\Models\Agenda;
use App\Models\Dokumentasi;
use App\Models\User;

class DokumentasiPolicy
{
    /**
     * Determine whether the user can view the documentation.
     */
    public function view(User $user, Dokumentasi $dokumentasi): bool
    {
        return $user->isAdmin()
            || (int) $dokumentasi->agenda->user_id === $user->getKey();
    }

    /**
     * Determine whether the user can upload documentation for an agenda.
     */
    public function create(User $user, Agenda $agenda): bool
    {
        return $user->isAdmin() || (int) $agenda->user_id === $user->getKey();
    }

    /**
     * Determine whether the user can delete the documentation.
     */
    public function delete(User $user, Dokumentasi $dokumentasi): bool
    {
        return $user->isAdmin()
            || (int) $dokumentasi->agenda->user_id === $user->getKey();
    }
}
