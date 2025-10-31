<?php

namespace App\Policies;

use App\Models\User;
use App\Models\StaffAssignment;
use Illuminate\Auth\Access\HandlesAuthorization;

class StaffAssignmentPolicy
{
    use HandlesAuthorization;

    public function viewAny(?User $user)
    {
        return true;
    }

    public function view(?User $user, StaffAssignment $assignment)
    {
        return true;
    }

    public function create(User $user)
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function update(User $user, StaffAssignment $assignment)
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }

    public function delete(User $user, StaffAssignment $assignment)
    {
        return $user->hasRole('Election Manager') || $user->hasRole('Admin');
    }
}
