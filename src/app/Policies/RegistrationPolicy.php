<?php

namespace App\Policies;

use App\Models\Registration;
use App\Models\User;

class RegistrationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Registration $registration): bool
    {
        return $user->id === $registration->user_id
            || $user->hasAnyRole(['super-admin', 'eo-admin']);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('registration.create')
            || $user->hasRole('super-admin');
    }

    public function approve(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'eo-admin'])
            && ($user->hasPermissionTo('registration.approve') || $user->hasRole('super-admin'));
    }
}
