<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ListEntity;

class ListEntityPolicy
{
    public function create(User $user): bool
    {
        return method_exists($user, 'hasRole') && ($user->hasRole('Election Manager') || $user->hasRole('Admin'));
    }

    public function update(User $user, ListEntity $list): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, ListEntity $list): bool
    {
        return $this->create($user);
    }
}
