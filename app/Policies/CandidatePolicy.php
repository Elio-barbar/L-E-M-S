<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Candidate;

class CandidatePolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('SUPER_ADMIN') 
            || $user->hasRole('ELECTORAL_COMMISSION') 
            || $user->hasRole('ELECTION_MANAGER');
    }

    public function update(User $user, Candidate $candidate): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, Candidate $candidate): bool
    {
        return $this->create($user);
    }
}
