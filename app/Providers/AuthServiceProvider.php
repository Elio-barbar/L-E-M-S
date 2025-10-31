<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Election;
use App\Policies\ElectionPolicy;
use App\Models\VoterOpinion;
use App\Policies\VoterOpinionPolicy;
use App\Models\Candidate;
use App\Policies\CandidatePolicy;
use App\Models\ListEntity;
use App\Policies\ListEntityPolicy;
use App\Models\Voter;
use App\Policies\VoterPolicy;
use App\Models\Registration;
use App\Policies\RegistrationPolicy;
use App\Models\PollingCenter;
use App\Policies\PollingCenterPolicy;
use App\Models\PollingStation;
use App\Policies\PollingStationPolicy;
use App\Models\VotingEligibility;
use App\Policies\VotingEligibilityPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Election::class => ElectionPolicy::class,
        \App\Models\VoterOpinion::class => \App\Policies\VoterOpinionPolicy::class,
        Candidate::class => CandidatePolicy::class,
        ListEntity::class => ListEntityPolicy::class,
        Voter::class => VoterPolicy::class,
        Registration::class => RegistrationPolicy::class,
        PollingCenter::class => PollingCenterPolicy::class,
        PollingStation::class => PollingStationPolicy::class,
        VotingEligibility::class => VotingEligibilityPolicy::class,
        \App\Models\Staff::class => \App\Policies\StaffPolicy::class,
        \App\Models\StaffAssignment::class => \App\Policies\StaffAssignmentPolicy::class,
    \App\Models\DelegateAccreditation::class => \App\Policies\DelegateAccreditationPolicy::class,
    \App\Models\CampaignMaterial::class => \App\Policies\CampaignMaterialPolicy::class,
    \App\Models\CampaignEvent::class => \App\Policies\CampaignEventPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

    // You may add gates here if needed
    }
}
