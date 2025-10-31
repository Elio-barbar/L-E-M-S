<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Staff;
use Illuminate\Auth\Access\HandlesAuthorization;

class StaffPolicy
{
    use HandlesAuthorization;

    public function viewAny(?User $user)
    {
        return true;
    }

    public function view(?User $user, Staff $staff)
    {
        return true;
    }

    public function create(User $user)
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function update(User $user, Staff $staff)
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function delete(User $user, Staff $staff)
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }
}
