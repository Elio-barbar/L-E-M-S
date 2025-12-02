<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VoterOpinion;

class VoterOpinionPolicy
{
    public function create(User $user): bool
    {
        // only users assigned to a party can create opinions
        return (bool) $user->party_id;
    }

    public function view(User $user, VoterOpinion $opinion): bool
    {
        // super admins or same party can view
        if ($user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION')) {
            return true;
        }

        return $user->party_id && $user->party_id === $opinion->party_id;
    }
}
