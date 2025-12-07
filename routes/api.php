<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\API\V1\Auth\AuthController;
use App\Http\Controllers\API\V1\Election\ElectionController;

// Database Visualizer Routes - For dashboard.html (NO v1 prefix - direct /api/ access)
Route::prefix('db')->group(function () {
    Route::get('tables', [\App\Http\Controllers\API\DatabaseVisualizerController::class, 'listTables']);
    Route::get('summary', [\App\Http\Controllers\API\DatabaseVisualizerController::class, 'getDatabaseSummary']);
    Route::post('sql', [\App\Http\Controllers\API\DatabaseVisualizerController::class, 'executeSql']); // NEW
    Route::get('table/{tableName}', [\App\Http\Controllers\API\DatabaseVisualizerController::class, 'getTableData']);
    Route::get('table/{tableName}/info', [\App\Http\Controllers\API\DatabaseVisualizerController::class, 'getTableInfo']);
    Route::get('table/{tableName}/search', [\App\Http\Controllers\API\DatabaseVisualizerController::class, 'searchTable']);
});

// Generic table data access for visualizer - simplified routes (NO v1 prefix)
Route::get('election', function() { return response()->json(['data' => DB::table('election')->get(), 'total' => DB::table('election')->count()]); });
Route::get('election_phase', function() { return response()->json(['data' => DB::table('election_phase')->get(), 'total' => DB::table('election_phase')->count()]); });
Route::get('governorate', function() { return response()->json(['data' => DB::table('governorate')->get(), 'total' => DB::table('governorate')->count()]); });
Route::get('district', function() { return response()->json(['data' => DB::table('district')->get(), 'total' => DB::table('district')->count()]); });
Route::get('city', function() { return response()->json(['data' => DB::table('city')->get(), 'total' => DB::table('city')->count()]); });
Route::get('electoral_zone', function() { return response()->json(['data' => DB::table('electoral_zone')->get(), 'total' => DB::table('electoral_zone')->count()]); });
// NEW: Missing pivot tables
Route::get('zone_community_seat', function() { return response()->json(['data' => DB::table('zone_community_seat')->get(), 'total' => DB::table('zone_community_seat')->count()]); });
Route::get('zone_district', function() { return response()->json(['data' => DB::table('zone_district')->get(), 'total' => DB::table('zone_district')->count()]); });
Route::get('polling_center', function() { return response()->json(['data' => DB::table('polling_center')->get(), 'total' => DB::table('polling_center')->count()]); });
Route::get('polling_station', function() { return response()->json(['data' => DB::table('polling_station')->get(), 'total' => DB::table('polling_station')->count()]); });
Route::get('party', function() { return response()->json(['data' => DB::table('party')->get(), 'total' => DB::table('party')->count()]); });
Route::get('alliance', function() { return response()->json(['data' => DB::table('alliance')->get(), 'total' => DB::table('alliance')->count()]); });
Route::get('party_alliance', function() { return response()->json(['data' => DB::table('party_alliance')->get(), 'total' => DB::table('party_alliance')->count()]); });
// NEW: Missing candidate_party pivot table
Route::get('candidate_party', function() { return response()->json(['data' => DB::table('candidate_party')->get(), 'total' => DB::table('candidate_party')->count()]); });
Route::get('candidate', function() { return response()->json(['data' => DB::table('candidate')->get(), 'total' => DB::table('candidate')->count()]); });
Route::get('list', function() { return response()->json(['data' => DB::table('list')->get(), 'total' => DB::table('list')->count()]); });
Route::get('list_candidate', function() { return response()->json(['data' => DB::table('list_candidate')->get(), 'total' => DB::table('list_candidate')->count()]); });
Route::get('voter', function() { return response()->json(['data' => DB::table('voter')->get(), 'total' => DB::table('voter')->count()]); });
Route::get('voting_eligibility', function() { return response()->json(['data' => DB::table('voting_eligibility')->get(), 'total' => DB::table('voting_eligibility')->count()]); });
Route::get('registration', function() { return response()->json(['data' => DB::table('registration')->get(), 'total' => DB::table('registration')->count()]); });
Route::get('voter_opinion', function() { return response()->json(['data' => DB::table('voter_opinion')->get(), 'total' => DB::table('voter_opinion')->count()]); });
Route::get('staff', function() { return response()->json(['data' => DB::table('staff')->get(), 'total' => DB::table('staff')->count()]); });
Route::get('staff_assignment', function() { return response()->json(['data' => DB::table('staff_assignment')->get(), 'total' => DB::table('staff_assignment')->count()]); });
// REMOVED: These tables don't exist (commented in SQL as "not needed now")
// Route::get('delegate_accreditation', function() { return response()->json(['data' => DB::table('delegate_accreditation')->get(), 'total' => DB::table('delegate_accreditation')->count()]); });
// Route::get('voting_machine', function() { return response()->json(['data' => DB::table('voting_machine')->get(), 'total' => DB::table('voting_machine')->count()]); });
Route::get('ballot', function() { return response()->json(['data' => DB::table('ballot')->get(), 'total' => DB::table('ballot')->count()]); });
Route::get('vote_batch', function() { return response()->json(['data' => DB::table('vote_batch')->get(), 'total' => DB::table('vote_batch')->count()]); });
Route::get('vote', function() { return response()->json(['data' => DB::table('vote')->get(), 'total' => DB::table('vote')->count()]); });
Route::get('count_record', function() { return response()->json(['data' => DB::table('count_record')->get(), 'total' => DB::table('count_record')->count()]); });
// NEW: Missing count total tables
Route::get('count_list_total', function() { return response()->json(['data' => DB::table('count_list_total')->get(), 'total' => DB::table('count_list_total')->count()]); });
Route::get('count_candidate_total', function() { return response()->json(['data' => DB::table('count_candidate_total')->get(), 'total' => DB::table('count_candidate_total')->count()]); });
// Fixed: 'results' table doesn't exist, should be 'result' (singular)
Route::get('result', function() { return response()->json(['data' => DB::table('result')->get(), 'total' => DB::table('result')->count()]); });
// REMOVED: These tables don't exist (commented in SQL as "Future enhancements")
// Route::get('result_history', function() { return response()->json(['data' => DB::table('result_history')->get(), 'total' => DB::table('result_history')->count()]); });
// Route::get('result_audits', function() { return response()->json(['data' => DB::table('result_audits')->get(), 'total' => DB::table('result_audits')->count()]); });
Route::get('donor', function() { return response()->json(['data' => DB::table('donor')->get(), 'total' => DB::table('donor')->count()]); });
Route::get('donation', function() { return response()->json(['data' => DB::table('donation')->get(), 'total' => DB::table('donation')->count()]); });
Route::get('campaign_material', function() { return response()->json(['data' => DB::table('campaign_material')->get(), 'total' => DB::table('campaign_material')->count()]); });
Route::get('campaign_event', function() { return response()->json(['data' => DB::table('campaign_event')->get(), 'total' => DB::table('campaign_event')->count()]); });
Route::get('debate', function() { return response()->json(['data' => DB::table('debate')->get(), 'total' => DB::table('debate')->count()]); });
Route::get('debate_participant', function() { return response()->json(['data' => DB::table('debate_participant')->get(), 'total' => DB::table('debate_participant')->count()]); });
Route::get('media_report', function() { return response()->json(['data' => DB::table('media_report')->get(), 'total' => DB::table('media_report')->count()]); });
// NEW: Missing tags and media_tag tables
Route::get('tags', function() { return response()->json(['data' => DB::table('tags')->get(), 'total' => DB::table('tags')->count()]); });
Route::get('media_tag', function() { return response()->json(['data' => DB::table('media_tag')->get(), 'total' => DB::table('media_tag')->count()]); });
Route::get('survey', function() { return response()->json(['data' => DB::table('survey')->get(), 'total' => DB::table('survey')->count()]); });
Route::get('survey_result', function() { return response()->json(['data' => DB::table('survey_result')->get(), 'total' => DB::table('survey_result')->count()]); });
Route::get('complaint', function() { return response()->json(['data' => DB::table('complaint')->get(), 'total' => DB::table('complaint')->count()]); });
Route::get('adjudication', function() { return response()->json(['data' => DB::table('adjudication')->get(), 'total' => DB::table('adjudication')->count()]); });
Route::get('observer_mission', function() { return response()->json(['data' => DB::table('observer_mission')->get(), 'total' => DB::table('observer_mission')->count()]); });
Route::get('observer_accreditation', function() { return response()->json(['data' => DB::table('observer_accreditation')->get(), 'total' => DB::table('observer_accreditation')->count()]); });
Route::get('observer_report', function() { return response()->json(['data' => DB::table('observer_report')->get(), 'total' => DB::table('observer_report')->count()]); });
Route::get('notification', function() { return response()->json(['data' => DB::table('notification')->get(), 'total' => DB::table('notification')->count()]); });

// NEW: Missing 6 tables for 50/50 complete schema (using actual database table names)
Route::get('user', function() { return response()->json(['data' => DB::table('user')->get(), 'total' => DB::table('user')->count()]); });
// Fixed: Use custom 'role' table (not Spatie 'roles')
Route::get('role', function() { return response()->json(['data' => DB::table('role')->get(), 'total' => DB::table('role')->count()]); });
// Fixed: Use custom 'role_assignment' table (not Spatie 'model_has_roles')
Route::get('role_assignment', function() { return response()->json(['data' => DB::table('role_assignment')->get(), 'total' => DB::table('role_assignment')->count()]); });
// REMOVED: Permission system not needed now per SQL schema (commented as "can be skipped for now")
// Route::get('permission', function() { return response()->json(['data' => DB::table('permissions')->get(), 'total' => DB::table('permissions')->count()]); });
// Route::get('role_permission', function() { return response()->json(['data' => DB::table('role_has_permissions')->get(), 'total' => DB::table('role_has_permissions')->count()]); });
// REMOVED: system_audit_log commented in SQL as "not needed now, can be added later if required"
// Route::get('system_audit_log', function() { return response()->json(['data' => DB::table('system_audit_logs')->get(), 'total' => DB::table('system_audit_logs')->count()]); });

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me', [AuthController::class, 'me']);
        });
    });

    // Statistics endpoint - public access for dashboard
    Route::get('statistics', [\App\Http\Controllers\API\V1\StatisticsController::class, 'index']);

    // Global Search endpoint - public access
    Route::get('search', [\App\Http\Controllers\API\V1\SearchController::class, 'search']);

    // Election resource
    Route::get('elections', [ElectionController::class, 'index']);
    Route::get('elections/{id}', [ElectionController::class, 'show']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('elections', [ElectionController::class, 'store']);
        Route::put('elections/{id}', [ElectionController::class, 'update']);
        Route::delete('elections/{id}', [ElectionController::class, 'destroy']);
    });

    // Candidate resource
    Route::get('candidates', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'index']);
    Route::get('candidates/search', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'search']); // NEW: Search endpoint
    Route::get('candidates/zone/{zone_id}', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'byZone']); // NEW: By Zone endpoint
    Route::get('candidates/{id}', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'show']);
    Route::get('candidates/{id}/full', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'showFull']); // NEW: Full data with relationships
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
        Route::post('candidates', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'store']);
        Route::put('candidates/{id}', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'update']);
        Route::delete('candidates/{id}', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'destroy']);
    });

    // ListEntity resource
    Route::get('lists', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'index']);
    Route::get('lists/{id}', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'show']);
    Route::get('lists/{id}/full', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'showFull']); // NEW: Full data with relationships
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
        Route::post('lists', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'store']);
        Route::put('lists/{id}', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'update']);
        Route::delete('lists/{id}', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'destroy']);
    });

    // Party (Makina Intikhabiya) endpoints - require auth and party role
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':PARTY_MANAGER'])->prefix('party')->group(function () {
        // Portal Endpoints (New)
        Route::get('dashboard', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'dashboard']);
        Route::get('dashboard/stats', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'dashboard']); // Alias for stats
        Route::get('dashboard/sentiment', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'sentimentDashboard']); // NEW: Fix for 500 error
        Route::get('dashboard/activity', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'activity']); // NEW
        Route::get('dashboard/top-zones', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'topZones']); // NEW
        
        Route::get('candidates', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'candidates']);
        Route::get('lists', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'lists']);
        Route::get('voters', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'voters']);
        Route::get('zones', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'zones']); // NEW: Fix for 404 error
        Route::get('delegates', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'delegates']); // NEW
        Route::get('results/live', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'liveResults']); // NEW: Fix for 404 error

        // Management Endpoints
        Route::get('candidates/available', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'getAvailableCandidates']);
        Route::post('candidates', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'addCandidates']);
        Route::post('lists', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'createList']);
        Route::post('lists/{id}/candidates', [\App\Http\Controllers\API\V1\Party\PartyPortalController::class, 'addCandidatesToList']);

        // Legacy endpoints
        Route::get('/', [\App\Http\Controllers\API\V1\Party\VoterSentimentController::class, 'index']);
        Route::post('voters/{voter}/opinions', [\App\Http\Controllers\API\V1\Party\VoterSentimentController::class, 'store']);
        
        // Party Dashboard Analytics (Makina Advanced Features)
        // Route::get('dashboard', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'index']); // Replaced by Portal Dashboard
        
        // Sentiment Analysis
        Route::prefix('sentiment')->group(function () {
            Route::get('summary', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'sentimentSummary']);
            Route::get('trends', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'sentimentTrends']);
            Route::get('zones', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'sentimentByZone']);
            Route::get('delegates', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'sentimentByDelegate']);
        });
        
        // Follow-up Management
        Route::get('follow-ups', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'followUps']);
        
        // Demographics Analysis
        Route::prefix('demographics')->group(function () {
            Route::get('/', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'demographics']);
            Route::get('zones', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'demographicsByZone']);
            Route::get('age', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'ageDistribution']);
            Route::get('gender', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'genderAnalysis']);
            Route::get('religion', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'religionAnalysis']);
            Route::get('targets', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'targetDemographics']);
        });
        
        // Turnout Analysis
        Route::prefix('turnout')->group(function () {
            Route::get('/', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'turnout']);
            Route::get('zones', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'turnoutByZone']);
            Route::get('hourly', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'hourlyTurnout']);
            Route::get('stations', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'turnoutByStation']);
            Route::get('low-areas', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'lowTurnoutAreas']);
            Route::get('mobilization', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'mobilizationTargets']);
            Route::get('comparison', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'turnoutComparison']);
        });
        
        // Export functionality (future)
        Route::get('export', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'export']);
    });

    // Voter resource
    Route::get('voters', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'index']);
    Route::get('voters/{id}', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'show']);
    Route::get('voters/{id}/full', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'showFull']); // NEW: Full data with relationships
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
        Route::post('voters', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'store']);
        Route::put('voters/{id}', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'update']);
        Route::delete('voters/{id}', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'destroy']);
    });

    // Registration resource
    Route::get('registrations', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'index']);
    Route::get('registrations/{id}', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'show']);
    Route::middleware(['auth:sanctum'])->post('registrations/{id}/vote', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'markVoted']); // NEW: Mark as voted
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
        Route::post('registrations', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'store']);
        Route::put('registrations/{id}', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'update']);
        Route::delete('registrations/{id}', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'destroy']);
    });

    // Polling centers & stations
    Route::get('centers', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'index']);
    Route::get('centers/{id}', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'show']);
    Route::get('centers/{id}/full', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'showFull']); // NEW: Full data with relationships
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
        Route::post('centers', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'store']);
        Route::put('centers/{id}', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'update']);
        Route::delete('centers/{id}', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'destroy']);
    });

    Route::get('stations', [\App\Http\Controllers\API\V1\Polling\PollingStationController::class, 'index']);
    Route::get('stations/{id}', [\App\Http\Controllers\API\V1\Polling\PollingStationController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
        Route::post('stations', [\App\Http\Controllers\API\V1\Polling\PollingStationController::class, 'store']);
        Route::put('stations/{id}', [\App\Http\Controllers\API\V1\Polling\PollingStationController::class, 'update']);
        Route::delete('stations/{id}', [\App\Http\Controllers\API\V1\Polling\PollingStationController::class, 'destroy']);
    });

    // Voting eligibility
    Route::get('eligibility', [\App\Http\Controllers\API\V1\Eligibility\VotingEligibilityController::class, 'index']);
    Route::get('eligibility/{id}', [\App\Http\Controllers\API\V1\Eligibility\VotingEligibilityController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
        Route::post('eligibility', [\App\Http\Controllers\API\V1\Eligibility\VotingEligibilityController::class, 'store']);
        Route::put('eligibility/{id}', [\App\Http\Controllers\API\V1\Eligibility\VotingEligibilityController::class, 'update']);
        Route::delete('eligibility/{id}', [\App\Http\Controllers\API\V1\Eligibility\VotingEligibilityController::class, 'destroy']);
    });

    // Delegate accreditations
    Route::get('accreditations', [\App\Http\Controllers\API\V1\DelegateAccreditation\DelegateAccreditationController::class, 'index']);
    Route::get('accreditations/{id}', [\App\Http\Controllers\API\V1\DelegateAccreditation\DelegateAccreditationController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
        Route::post('accreditations', [\App\Http\Controllers\API\V1\DelegateAccreditation\DelegateAccreditationController::class, 'store']);
        Route::put('accreditations/{id}', [\App\Http\Controllers\API\V1\DelegateAccreditation\DelegateAccreditationController::class, 'update']);
        Route::delete('accreditations/{id}', [\App\Http\Controllers\API\V1\DelegateAccreditation\DelegateAccreditationController::class, 'destroy']);
    });

    // Staff endpoints
    Route::middleware('auth:sanctum')->get('staff/me', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'me']); // NEW: Staff Profile
    Route::get('staff', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'index']);
    Route::get('staff/{id}', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
        Route::post('staff', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'store']);
        Route::put('staff/{id}', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'update']);
        Route::delete('staff/{id}', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'destroy']);
    });

    // Staff assignments
    Route::get('assignments', [\App\Http\Controllers\API\V1\Staff\StaffAssignmentController::class, 'index']);
    Route::get('assignments/{id}', [\App\Http\Controllers\API\V1\Staff\StaffAssignmentController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
        Route::post('assignments', [\App\Http\Controllers\API\V1\Staff\StaffAssignmentController::class, 'store']);
        Route::put('assignments/{id}', [\App\Http\Controllers\API\V1\Staff\StaffAssignmentController::class, 'update']);
        Route::delete('assignments/{id}', [\App\Http\Controllers\API\V1\Staff\StaffAssignmentController::class, 'destroy']);
    });

    // Results endpoints
    Route::prefix('results')->group(function () {
        // Public access - viewing results
        Route::get('dashboard', [\App\Http\Controllers\API\V1\ResultsController::class, 'getPublicDashboardStats']);
        Route::get('elections/{electionId}', [\App\Http\Controllers\API\V1\ResultsController::class, 'getElectionResults']);
        Route::get('elections/{electionId}/parties', [\App\Http\Controllers\API\V1\ResultsController::class, 'getPartyResults']);
        Route::get('zones/{zoneId}', [\App\Http\Controllers\API\V1\ResultsController::class, 'getZoneResults']);
        Route::get('candidates/{candidateId}', [\App\Http\Controllers\API\V1\ResultsController::class, 'getCandidateResults']);
        
        // Protected routes - calculation and publishing
        Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTORAL_COMMISSION|SUPER_ADMIN'])->group(function () {
            Route::post('calculate', [\App\Http\Controllers\API\V1\ResultsController::class, 'calculate'])->middleware('throttle:results');
            Route::post('calculate/{electionId}', [\App\Http\Controllers\API\V1\ResultsController::class, 'calculateElection']);
            Route::post('publish', [\App\Http\Controllers\API\V1\ResultsController::class, 'publish']);
            Route::post('elections/{electionId}/certify', [\App\Http\Controllers\API\V1\ResultsController::class, 'certifyResults']);
            Route::post('elections/{electionId}/publish', [\App\Http\Controllers\API\V1\ResultsController::class, 'publishResults']);
        });
        
        // Reports - require appropriate permissions
        Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTORAL_COMMISSION|ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
            Route::get('reports/summary/{electionId}', [\App\Http\Controllers\API\V1\ResultsController::class, 'getSummaryReport']);
            Route::get('reports/detailed/{electionId}', [\App\Http\Controllers\API\V1\ResultsController::class, 'getDetailedReport']);
        });
    });

    // Admin Management endpoints - Super Admin and Electoral Commission only
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':SUPER_ADMIN|ELECTORAL_COMMISSION'])->prefix('admin')->group(function () {
        // System Health & Monitoring
        Route::get('system-health', [\App\Http\Controllers\API\V1\AdminController::class, 'systemHealth']);
        Route::get('statistics', [\App\Http\Controllers\API\V1\AdminController::class, 'getStatistics']);
        Route::get('statistics/overview', [\App\Http\Controllers\API\V1\AdminController::class, 'getStatisticsOverview']);
        Route::get('audit-logs', [\App\Http\Controllers\API\V1\AdminController::class, 'auditLogs']);
        Route::get('activity-logs', [\App\Http\Controllers\API\V1\AdminController::class, 'auditLogs']);
        
        // User Management
        Route::get('users', [\App\Http\Controllers\API\V1\AdminController::class, 'getUsers']);
        Route::get('users/{id}', [\App\Http\Controllers\API\V1\AdminController::class, 'getUser']);
        Route::post('users', [\App\Http\Controllers\API\V1\AdminController::class, 'createUser']);
        Route::put('users/{id}', [\App\Http\Controllers\API\V1\AdminController::class, 'updateUser']);
        Route::delete('users/{id}', [\App\Http\Controllers\API\V1\AdminController::class, 'deleteUser']);
        Route::post('users/{id}/roles', [\App\Http\Controllers\API\V1\AdminController::class, 'assignRoles']);
        Route::delete('users/{id}/roles/{role}', [\App\Http\Controllers\API\V1\AdminController::class, 'removeRole']);
        
        // Role & Permission Management
        Route::get('roles', [\App\Http\Controllers\API\V1\AdminController::class, 'getRoles']);
        Route::get('roles/{id}', [\App\Http\Controllers\API\V1\AdminController::class, 'getRoleDetails']);
        Route::get('permissions', [\App\Http\Controllers\API\V1\AdminController::class, 'getPermissions']);
    });

    // Complaint Management endpoints
    Route::prefix('complaints')->group(function () {
        // Public: View complaints
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/', [\App\Http\Controllers\API\V1\ComplaintController::class, 'index']);
            Route::get('statistics', [\App\Http\Controllers\API\V1\ComplaintController::class, 'statistics']);
            Route::get('{id}', [\App\Http\Controllers\API\V1\ComplaintController::class, 'show']);
            
            // Anyone authenticated can file a complaint
            Route::post('/', [\App\Http\Controllers\API\V1\ComplaintController::class, 'store']);
        });
        
        // Electoral Commission & Election Managers: Manage complaints
        Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTORAL_COMMISSION|ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
            Route::put('{id}/status', [\App\Http\Controllers\API\V1\ComplaintController::class, 'updateStatus']);
            Route::post('{id}/adjudicate', [\App\Http\Controllers\API\V1\ComplaintController::class, 'adjudicate']);
            Route::delete('{id}', [\App\Http\Controllers\API\V1\ComplaintController::class, 'destroy']);
        });
    });

    // Observer Management endpoints
    Route::prefix('observers')->group(function () {
        // Public statistics
        Route::get('statistics', [\App\Http\Controllers\API\V1\ObserverController::class, 'statistics']);
        
        // Authenticated: View observer data
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('missions', [\App\Http\Controllers\API\V1\ObserverController::class, 'getMissions']);
            Route::get('missions/{id}', [\App\Http\Controllers\API\V1\ObserverController::class, 'getMission']);
            Route::get('accreditations', [\App\Http\Controllers\API\V1\ObserverController::class, 'getAccreditations']);
            Route::get('reports', [\App\Http\Controllers\API\V1\ObserverController::class, 'getReports']);
        });
        
        // Electoral Commission & Election Observers: Manage missions and accreditations
        Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTORAL_COMMISSION|ELECTION_MANAGER|SUPER_ADMIN'])->group(function () {
            Route::post('missions', [\App\Http\Controllers\API\V1\ObserverController::class, 'createMission']);
            Route::put('missions/{id}', [\App\Http\Controllers\API\V1\ObserverController::class, 'updateMission']);
            Route::post('accreditations', [\App\Http\Controllers\API\V1\ObserverController::class, 'createAccreditation']);
        });
        
        // Election Observers: Submit reports
        Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':ELECTION_OBSERVER|ELECTORAL_COMMISSION|SUPER_ADMIN'])->group(function () {
            Route::post('reports', [\App\Http\Controllers\API\V1\ObserverController::class, 'createReport']);
        });
    });

    // Party Portal (Makina) Endpoints
    Route::prefix('party')->middleware(['auth:sanctum'])->group(function () {
        Route::get('dashboard', [\App\Http\Controllers\API\V1\PartyDashboardController::class, 'dashboard']);
        Route::get('voters', [\App\Http\Controllers\API\V1\Party\PartyVoterController::class, 'index']);
        Route::post('opinion', [\App\Http\Controllers\API\V1\Party\PartyVoterController::class, 'storeOpinion']);
        Route::get('stats', [\App\Http\Controllers\API\V1\Party\PartyVoterController::class, 'stats']);
        Route::get('demographics', [\App\Http\Controllers\API\V1\Party\PartyVoterController::class, 'demographics']);
    });

    // Polling Station Locator
    Route::get('polling-stations/find', [\App\Http\Controllers\API\V1\Polling\PollingStationLocatorController::class, 'find']);
});

// Load additional campaign routes (donations etc.)
require base_path('routes/api_campaign_extra.php');

// Load new API endpoints (count ingestion, geography, parties, finance, etc.)
require base_path('routes/api_new_endpoints.php');
