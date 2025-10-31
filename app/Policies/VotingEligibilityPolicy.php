<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VotingEligibility;

class VotingEligibilityPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function update(User $user, VotingEligibility $elig): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function delete(User $user, VotingEligibility $elig): bool
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }
}
