<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PollingCenter;

class PollingCenterPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function update(User $user, PollingCenter $center): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function delete(User $user, PollingCenter $center): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }
}
