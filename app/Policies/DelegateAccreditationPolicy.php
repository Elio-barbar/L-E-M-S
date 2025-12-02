<?php

namespace App\Policies;

use App\Models\User;
use App\Models\DelegateAccreditation;
use Illuminate\Auth\Access\HandlesAuthorization;

class DelegateAccreditationPolicy
{
    use HandlesAuthorization;

    public function viewAny(?User $user)
    {
        return true;
    }

    public function view(?User $user, DelegateAccreditation $acc)
    {
        return true;
    }

    public function create(User $user)
    {
        return $user->hasRole('SUPER_ADMIN') 
            || $user->hasRole('ELECTORAL_COMMISSION') 
            || $user->hasRole('ELECTION_MANAGER');
    }

    public function update(User $user, DelegateAccreditation $acc)
    {
        return $this->create($user);
    }

    public function delete(User $user, DelegateAccreditation $acc)
    {
        return $this->create($user);
    }
}
