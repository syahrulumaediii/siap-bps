<?php

namespace App\Policies;

use App\Enums\ApprovalStatus;
use App\Models\Agenda;
use App\Models\Sppd;
use App\Models\User;

class SppdPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin()
            || $user->hasPermission('sppd.view-all')
            || $user->hasPermission('sppd.view-own')
            || $user->isPanelUser();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Sppd $sppd): bool
    {
        if ($user->isSuperAdmin() || $user->hasPermission('sppd.view-all')) {
            return true;
        }

        if ($user->hasPermission('sppd.view-own') && ($sppd->user_id === $user->id || $sppd->created_by === $user->id)) {
            return true;
        }

        if ($user->isPanelUser() && ($user->can('approval.view') || $user->can('sppd.verify') || $user->can('sppd.approve'))) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, ?Agenda $agenda = null): bool
    {
        if (! $user->isSuperAdmin() && ! $user->hasPermission('sppd.create')) {
            return false;
        }

        if ($agenda === null) {
            return true;
        }

        if ($agenda->sppd()->exists()) {
            return false;
        }

        if ($user->isAdmin() || $user->hasPermission('sppd.view-all')) {
            return true;
        }

        return $agenda->user_id === $user->id || $agenda->created_by === $user->id;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Sppd $sppd): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->hasPermission('sppd.update-all')) {
            return true;
        }

        $adalahPemilik = $sppd->user_id === $user->id || $sppd->created_by === $user->id;
        $statusBolehEdit = in_array($sppd->status, [ApprovalStatus::Diajukan, ApprovalStatus::Revisi], true);

        return $adalahPemilik && $statusBolehEdit && $user->hasPermission('sppd.update-own');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Sppd $sppd): bool
    {
        if ($user->isSuperAdmin() || $user->isAdmin() || $user->hasPermission('sppd.update-all')) {
            return true;
        }

        if (! in_array($sppd->status, [ApprovalStatus::Diajukan, ApprovalStatus::Revisi], true)) {
            return false;
        }

        return ($sppd->user_id === $user->id || $sppd->created_by === $user->id)
            && $user->hasPermission('sppd.update-own');
    }

    /**
     * Determine whether the user can submit the model for approval.
     */
    public function submit(User $user, Sppd $sppd): bool
    {
        if (! in_array($sppd->status, [ApprovalStatus::Revisi, ApprovalStatus::Ditolak], true)) {
            return false;
        }

        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return true;
        }

        return ($sppd->user_id === $user->id || $sppd->created_by === $user->id)
            && $user->hasPermission('sppd.submit');
    }

    /**
     * Determine whether the user can download the SPPD Word document.
     */
    public function download(User $user, Sppd $sppd): bool
    {
        return $this->view($user, $sppd);
    }
}
