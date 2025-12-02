<?php

namespace App\Policies;

use App\Models\User;
use App\Models\CampaignEvent;

class CampaignEventPolicy
{
    public function viewAny(?User $user)
    {
        return $user !== null;
    }

    public function view(?User $user, CampaignEvent $event)
    {
        return $user !== null;
    }

    public function create(User $user)
    {
        // allow any authenticated user to create events
        return $user !== null;
    }

    public function update(User $user, CampaignEvent $event)
    {
        // updates (e.g., changing details) should be managerial
        return $user->hasRole('SUPER_ADMIN') 
            || $user->hasRole('ELECTORAL_COMMISSION') 
            || $user->hasRole('ELECTION_MANAGER');
    }

    public function delete(User $user, CampaignEvent $event)
    {
        return $user->hasRole('SUPER_ADMIN') 
            || $user->hasRole('ELECTORAL_COMMISSION') 
            || $user->hasRole('ELECTION_MANAGER');
    }
}
