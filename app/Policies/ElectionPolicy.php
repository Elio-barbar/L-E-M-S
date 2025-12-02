<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Election;

class ElectionPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasRole('SUPER_ADMIN') 
            || $user->hasRole('ELECTORAL_COMMISSION') 
            || $user->hasRole('ELECTION_MANAGER');
    }
}
