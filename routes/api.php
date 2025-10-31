<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\Auth\AuthController;
use App\Http\Controllers\API\V1\Election\ElectionController;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me', [AuthController::class, 'me']);
        });
    });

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
    Route::get('candidates/{id}', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('candidates', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'store']);
        Route::put('candidates/{id}', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'update']);
        Route::delete('candidates/{id}', [\App\Http\Controllers\API\V1\Candidate\CandidateController::class, 'destroy']);
    });

    // ListEntity resource
    Route::get('lists', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'index']);
    Route::get('lists/{id}', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('lists', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'store']);
        Route::put('lists/{id}', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'update']);
        Route::delete('lists/{id}', [\App\Http\Controllers\API\V1\ListEntity\ListEntityController::class, 'destroy']);
    });

    // Party (Makina) endpoints - require auth and party role
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Party Manager|Party Delegate'])->prefix('party')->group(function () {
        Route::get('/', [\App\Http\Controllers\API\V1\Party\VoterSentimentController::class, 'index']);
        Route::post('voters/{voter}/opinions', [\App\Http\Controllers\API\V1\Party\VoterSentimentController::class, 'store']);
    });

    // Voter resource
    Route::get('voters', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'index']);
    Route::get('voters/{id}', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('voters', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'store']);
        Route::put('voters/{id}', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'update']);
        Route::delete('voters/{id}', [\App\Http\Controllers\API\V1\Voter\VoterController::class, 'destroy']);
    });

    // Registration resource
    Route::get('registrations', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'index']);
    Route::get('registrations/{id}', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('registrations', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'store']);
        Route::put('registrations/{id}', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'update']);
        Route::delete('registrations/{id}', [\App\Http\Controllers\API\V1\Registration\RegistrationController::class, 'destroy']);
    });

    // Polling centers & stations
    Route::get('centers', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'index']);
    Route::get('centers/{id}', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('centers', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'store']);
        Route::put('centers/{id}', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'update']);
        Route::delete('centers/{id}', [\App\Http\Controllers\API\V1\Polling\PollingCenterController::class, 'destroy']);
    });

    Route::get('stations', [\App\Http\Controllers\API\V1\Polling\PollingStationController::class, 'index']);
    Route::get('stations/{id}', [\App\Http\Controllers\API\V1\Polling\PollingStationController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('stations', [\App\Http\Controllers\API\V1\Polling\PollingStationController::class, 'store']);
        Route::put('stations/{id}', [\App\Http\Controllers\API\V1\Polling\PollingStationController::class, 'update']);
        Route::delete('stations/{id}', [\App\Http\Controllers\API\V1\Polling\PollingStationController::class, 'destroy']);
    });

    // Voting eligibility
    Route::get('eligibility', [\App\Http\Controllers\API\V1\Eligibility\VotingEligibilityController::class, 'index']);
    Route::get('eligibility/{id}', [\App\Http\Controllers\API\V1\Eligibility\VotingEligibilityController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('eligibility', [\App\Http\Controllers\API\V1\Eligibility\VotingEligibilityController::class, 'store']);
        Route::put('eligibility/{id}', [\App\Http\Controllers\API\V1\Eligibility\VotingEligibilityController::class, 'update']);
        Route::delete('eligibility/{id}', [\App\Http\Controllers\API\V1\Eligibility\VotingEligibilityController::class, 'destroy']);
    });

    // Delegate accreditations
    Route::get('accreditations', [\App\Http\Controllers\API\V1\DelegateAccreditation\DelegateAccreditationController::class, 'index']);
    Route::get('accreditations/{id}', [\App\Http\Controllers\API\V1\DelegateAccreditation\DelegateAccreditationController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('accreditations', [\App\Http\Controllers\API\V1\DelegateAccreditation\DelegateAccreditationController::class, 'store']);
        Route::put('accreditations/{id}', [\App\Http\Controllers\API\V1\DelegateAccreditation\DelegateAccreditationController::class, 'update']);
        Route::delete('accreditations/{id}', [\App\Http\Controllers\API\V1\DelegateAccreditation\DelegateAccreditationController::class, 'destroy']);
    });

    // Staff endpoints
    Route::get('staff', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'index']);
    Route::get('staff/{id}', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('staff', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'store']);
        Route::put('staff/{id}', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'update']);
        Route::delete('staff/{id}', [\App\Http\Controllers\API\V1\Staff\StaffController::class, 'destroy']);
    });

    // Staff assignments
    Route::get('assignments', [\App\Http\Controllers\API\V1\Staff\StaffAssignmentController::class, 'index']);
    Route::get('assignments/{id}', [\App\Http\Controllers\API\V1\Staff\StaffAssignmentController::class, 'show']);
    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('assignments', [\App\Http\Controllers\API\V1\Staff\StaffAssignmentController::class, 'store']);
        Route::put('assignments/{id}', [\App\Http\Controllers\API\V1\Staff\StaffAssignmentController::class, 'update']);
        Route::delete('assignments/{id}', [\App\Http\Controllers\API\V1\Staff\StaffAssignmentController::class, 'destroy']);
    });
});

// Load additional campaign routes (donations etc.)
require base_path('routes/api_campaign_extra.php');
