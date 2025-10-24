<?php

namespace App\Policies;

use App\Models\Participante;
use App\Models\User;

class ParticipantePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('participantes.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Participante $participante): bool
    {
        return $user->can('participantes.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('participantes.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Participante $participante): bool
    {
        return $user->can('participantes.edit');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Participante $participante): bool
    {
        return $user->can('participantes.delete');
    }

    /**
     * Determine whether the user can import participants.
     */
    public function import(User $user): bool
    {
        return $user->can('participantes.import');
    }

    /**
     * Determine whether the user can export participants.
     */
    public function export(User $user): bool
    {
        return $user->can('participantes.export');
    }
}
