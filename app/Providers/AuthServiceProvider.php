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

        // Count verification workflow
        Gate::define('verify-count', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION') || $user->hasRole('ELECTION_MANAGER');
        });

        // Geographic entity management
        Gate::define('manage-geography', function ($user) {
            return $user->hasRole('SUPER_ADMIN');
        });

        // Party & alliance management
        Gate::define('manage-parties', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION');
        });

        Gate::define('manage-alliances', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION');
        });

        // Finance management
        Gate::define('manage-donors', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION');
        });

        Gate::define('manage-donations', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION');
        });

        Gate::define('view-finance-reports', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION');
        });

        // Media management
        Gate::define('manage-media', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION');
        });

        // Survey management
        Gate::define('manage-surveys', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION');
        });

        // Debate management
        Gate::define('manage-debates', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION');
        });

        // Notifications
        Gate::define('send-notifications', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || $user->hasRole('ELECTORAL_COMMISSION');
        });

        // Results viewing - allow any authenticated user to view published results
        // Also check for role codes (new system) in addition to legacy role names
        Gate::define('view-results', function ($user) {
            // Allow any authenticated user to view published results
            // Or check if user has one of the relevant roles
            if ($user) {
                return true; // Any authenticated user can view published results
            }
            return false;
        });

        // Results calculation - restricted to commission staff
        Gate::define('calculate-results', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || 
                   $user->hasRole('ELECTORAL_COMMISSION');
        });

        // Results publishing - restricted to commission staff
        Gate::define('publish-results', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || 
                   $user->hasRole('ELECTORAL_COMMISSION');
        });

        // Vote Batch Management - Allow Staff to manage batches
        Gate::define('manage-votes', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || 
                   $user->hasRole('ELECTORAL_COMMISSION') ||
                   $user->staff_id !== null; // Check if user is a staff member
        });

        // Vote Recording - Allow Staff to record votes
        Gate::define('record-vote', function ($user) {
            return $user->hasRole('SUPER_ADMIN') || 
                   $user->hasRole('ELECTORAL_COMMISSION') ||
                   $user->staff_id !== null; // Check if user is a staff member
        });
    }
}
