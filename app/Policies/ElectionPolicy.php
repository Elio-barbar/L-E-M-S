<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Election;

class ElectionPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasRole('Super Admin') || $user->hasPermissionTo('manage-elections');
    }
}
