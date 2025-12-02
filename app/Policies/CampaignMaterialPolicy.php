<?php

namespace App\Policies;

use App\Models\User;
use App\Models\CampaignMaterial;

class CampaignMaterialPolicy
{
    public function viewAny(?User $user)
    {
        // listing materials requires authentication in routes; allow any authenticated
        return $user !== null;
    }

    public function view(?User $user, CampaignMaterial $material)
    {
        return $user !== null;
    }

    public function create(User $user)
    {
        // allow any authenticated user to create materials
        return $user !== null;
    }

    public function update(User $user, CampaignMaterial $material)
    {
        // restrict ordinary updates (except approval) to Election Manager or Admin
        return $user->hasRole('SUPER_ADMIN') 
            || $user->hasRole('ELECTORAL_COMMISSION') 
            || $user->hasRole('ELECTION_MANAGER');
    }

    public function approve(User $user, CampaignMaterial $material)
    {
        // approving content is managerial
        return $user->hasRole('SUPER_ADMIN') 
            || $user->hasRole('ELECTORAL_COMMISSION') 
            || $user->hasRole('ELECTION_MANAGER');
    }

    public function delete(User $user, CampaignMaterial $material)
    {
        return $user->hasRole('SUPER_ADMIN') 
            || $user->hasRole('ELECTORAL_COMMISSION') 
            || $user->hasRole('ELECTION_MANAGER');
    }
}
