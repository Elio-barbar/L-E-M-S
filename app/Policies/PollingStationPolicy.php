<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PollingStation;

class PollingStationPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function update(User $user, PollingStation $station): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function delete(User $user, PollingStation $station): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }
}
