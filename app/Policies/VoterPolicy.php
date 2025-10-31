<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Voter;

class VoterPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function update(User $user, Voter $voter): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function delete(User $user, Voter $voter): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }
}
