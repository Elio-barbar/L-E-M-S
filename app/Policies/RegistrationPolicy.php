<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Registration;

class RegistrationPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function update(User $user, Registration $registration): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function delete(User $user, Registration $registration): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }
}
