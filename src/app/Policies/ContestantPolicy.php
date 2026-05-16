<?php

namespace App\Policies;

use App\Models\Contestant;
use App\Models\User;

class ContestantPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['contestant.view'])
            || $user->hasAnyRole(['super-admin', 'eo-admin', 'judge', 'participant', 'handler']);
    }

    public function view(User $user, Contestant $contestant): bool
    {
        return $user->id === $contestant->user_id
            || $user->hasAnyRole(['super-admin', 'eo-admin', 'judge']);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('contestant.create')
            || $user->hasRole('super-admin');
    }

    public function update(User $user, Contestant $contestant): bool
    {
        return ($user->id === $contestant->user_id && $user->hasPermissionTo('contestant.update'))
            || $user->hasRole('super-admin');
    }

    public function delete(User $user, Contestant $contestant): bool
    {
        return ($user->id === $contestant->user_id && $user->hasPermissionTo('contestant.delete'))
            || $user->hasRole('super-admin');
    }
}
