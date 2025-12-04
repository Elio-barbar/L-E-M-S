<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\Count\CountRecordController;
use App\Http\Controllers\API\V1\Vote\VoteBatchController;
use App\Http\Controllers\API\V1\Vote\BallotController;
use App\Http\Controllers\API\V1\Vote\VoteController;
use App\Http\Controllers\API\V1\Geography\GeographyController;
use App\Http\Controllers\API\V1\Party\PartyController;
use App\Http\Controllers\API\V1\Party\PartyPortalController;
use App\Http\Controllers\API\V1\Party\AllianceController;
use App\Http\Controllers\API\V1\Finance\DonorController;
use App\Http\Controllers\API\V1\Finance\DonationController;
use App\Http\Controllers\API\V1\Media\MediaController;
use App\Http\Controllers\API\V1\Survey\SurveyController;
use App\Http\Controllers\API\V1\Debate\DebateController;
use App\Http\Controllers\API\V1\Notification\NotificationController;

/*
|--------------------------------------------------------------------------
| NEW API V1 Routes - Missing Endpoints Implementation
|--------------------------------------------------------------------------
|
| Public Portal Access: View-only endpoints for election data
| Protected Access: Create/Update/Delete operations require authentication
|
*/

Route::prefix('v1')->group(function () {

    // ==================== GEOGRAPHY - PUBLIC READ ====================
    // Nested under /geography prefix
    Route::prefix('geography')->group(function () {
        // Public: View geography data
        Route::get('governorates', [GeographyController::class, 'indexGovernorates']);
        Route::get('governorates/{id}', [GeographyController::class, 'showGovernorate']);
        Route::get('districts', [GeographyController::class, 'indexDistricts']);
        Route::get('districts/{id}', [GeographyController::class, 'showDistrict']);
        Route::get('zones', [GeographyController::class, 'indexZones']);
        Route::get('zones/{id}', [GeographyController::class, 'showZone']);
    });

    // Root-level geography routes (for API consistency)
    Route::get('governorates', [GeographyController::class, 'indexGovernorates']);
    Route::get('governorates/{id}', [GeographyController::class, 'showGovernorate']);
    Route::get('districts', [GeographyController::class, 'indexDistricts']);
    Route::get('districts/{id}', [GeographyController::class, 'showDistrict']);
    Route::get('electoral-zones', [GeographyController::class, 'indexZones']);
    Route::get('electoral-zones/{id}', [GeographyController::class, 'showZone']);
    Route::get('community-seats', [GeographyController::class, 'indexCommunitySeats']);
    Route::get('community-seats/{id}', [GeographyController::class, 'showCommunitySeat']);

    // ==================== PARTIES - PUBLIC READ ====================
    Route::get('parties', [PartyController::class, 'index']);
    Route::get('parties/{party}', [PartyController::class, 'show']);

    // ==================== ALLIANCES - PUBLIC READ ====================
    Route::get('alliances', [AllianceController::class, 'index']);
    Route::get('alliances/{id}', [AllianceController::class, 'show']);

    // ==================== MEDIA REPORTS - PUBLIC READ ====================
    Route::get('media', [MediaController::class, 'index']); // List available endpoints
    Route::get('media/reports', [MediaController::class, 'indexReports']);
    Route::get('media/reports/{id}', [MediaController::class, 'showReport']);
    Route::get('media/tags', [MediaController::class, 'indexTags']);

    // ==================== SURVEYS - PUBLIC READ ====================
    Route::get('surveys', [SurveyController::class, 'index']);
    Route::get('surveys/{id}', [SurveyController::class, 'show']);
    Route::get('surveys/{surveyId}/results', [SurveyController::class, 'results']);

    // ==================== DEBATES - PUBLIC READ ====================
    Route::get('debates', [DebateController::class, 'index']);
    Route::get('debates/{id}', [DebateController::class, 'show']);

    // ==================== PROTECTED ROUTES (AUTH REQUIRED) ====================
    Route::middleware(['auth:sanctum'])->group(function () {

    // ==================== GEOGRAPHY - PROTECTED WRITE ====================
    Route::prefix('geography')->group(function () {
        Route::post('governorates', [GeographyController::class, 'storeGovernorate']);
        Route::put('governorates/{id}', [GeographyController::class, 'updateGovernorate']);
        Route::delete('governorates/{id}', [GeographyController::class, 'destroyGovernorate']);
        Route::post('districts', [GeographyController::class, 'storeDistrict']);
        Route::put('districts/{id}', [GeographyController::class, 'updateDistrict']);
        Route::delete('districts/{id}', [GeographyController::class, 'destroyDistrict']);
        Route::post('zones', [GeographyController::class, 'storeZone']);
        Route::put('zones/{id}', [GeographyController::class, 'updateZone']);
        Route::delete('zones/{id}', [GeographyController::class, 'destroyZone']);
        Route::post('zones/{zoneId}/community-seats', [GeographyController::class, 'setCommunitySeats']);
    });

    // Root-level geography protected routes
    Route::post('governorates', [GeographyController::class, 'storeGovernorate']);
    Route::put('governorates/{id}', [GeographyController::class, 'updateGovernorate']);
    Route::delete('governorates/{id}', [GeographyController::class, 'destroyGovernorate']);
    Route::post('districts', [GeographyController::class, 'storeDistrict']);
    Route::put('districts/{id}', [GeographyController::class, 'updateDistrict']);
    Route::delete('districts/{id}', [GeographyController::class, 'destroyDistrict']);
    Route::post('electoral-zones', [GeographyController::class, 'storeZone']);
    Route::put('electoral-zones/{id}', [GeographyController::class, 'updateZone']);
    Route::delete('electoral-zones/{id}', [GeographyController::class, 'destroyZone']);
    Route::post('electoral-zones/{zoneId}/community-seats', [GeographyController::class, 'setCommunitySeats']);
    Route::post('community-seats', [GeographyController::class, 'storeCommunitySeat']);
    Route::put('community-seats/{id}', [GeographyController::class, 'updateCommunitySeat']);
    Route::delete('community-seats/{id}', [GeographyController::class, 'destroyCommunitySeat']);

    // ==================== PARTIES - PROTECTED WRITE ====================
    Route::post('parties', [PartyController::class, 'store']);
    Route::put('parties/{party}', [PartyController::class, 'update']);
    Route::patch('parties/{party}', [PartyController::class, 'update']);
    Route::delete('parties/{party}', [PartyController::class, 'destroy']);

    // ==================== PARTY PORTAL (MAKINA INTIKHABIYA) ====================
    Route::prefix('party')->group(function () {
        Route::get('me', [PartyPortalController::class, 'me']);
        Route::put('me', [PartyPortalController::class, 'updateProfile']);
        Route::get('dashboard', [PartyPortalController::class, 'dashboard']);
        Route::get('dashboard/sentiment', [PartyPortalController::class, 'sentimentDashboard']); // NEW
        Route::get('candidates', [PartyPortalController::class, 'candidates']);
        Route::get('lists', [PartyPortalController::class, 'lists']);
        Route::get('voters', [PartyPortalController::class, 'voters']);
        Route::get('voters/{id}', [PartyPortalController::class, 'voterProfile']); // NEW
        Route::post('voters/{id}/sentiment', [PartyPortalController::class, 'logSentiment']); // NEW
    });

    // ==================== ALLIANCES - PROTECTED WRITE ====================
    Route::post('alliances', [AllianceController::class, 'store']);
    Route::put('alliances/{id}', [AllianceController::class, 'update']);
    Route::delete('alliances/{id}', [AllianceController::class, 'destroy']);
    Route::post('alliances/{id}/parties', [AllianceController::class, 'addParty']);
    Route::delete('alliances/{id}/parties/{partyId}', [AllianceController::class, 'removeParty']);

    // ==================== COUNT INGESTION & VERIFICATION ====================
    Route::prefix('counts')->group(function () {
        Route::get('/', [CountRecordController::class, 'index']);
        Route::get('/pending', [CountRecordController::class, 'pending']);
        Route::get('/zone/{zoneId}', [CountRecordController::class, 'byZone']);
        Route::get('/station/{stationId}', [CountRecordController::class, 'byStation']);
        Route::post('/', [CountRecordController::class, 'store']);
        Route::post('/batch-upload', [CountRecordController::class, 'batchUpload']);
        Route::get('/{id}', [CountRecordController::class, 'show']);
        Route::put('/{id}', [CountRecordController::class, 'update']);
        Route::post('/{id}/verify', [CountRecordController::class, 'verify']);
        Route::post('/{id}/dispute', [CountRecordController::class, 'dispute']);
    });

    // ==================== VOTE BATCHES ====================
    Route::prefix('vote-batches')->group(function () {
        Route::get('/', [VoteBatchController::class, 'index']);
        Route::post('/', [VoteBatchController::class, 'store']);
        Route::get('/{id}', [VoteBatchController::class, 'show']);
        Route::post('/{id}/close', [VoteBatchController::class, 'close']);
    });

    // ==================== BALLOTS ====================
    Route::apiResource('ballots', BallotController::class);

    // ==================== VOTES ====================
    Route::prefix('votes')->group(function () {
        Route::get('/', [VoteController::class, 'index']);
        Route::post('/', [VoteController::class, 'store']);
        Route::get('/batch/{batchId}', [VoteController::class, 'byBatch']);
        Route::get('/{id}', [VoteController::class, 'show']);
    });

    // ==================== DONORS ====================
    Route::prefix('donors')->group(function () {
        Route::get('/', [DonorController::class, 'index']);
        Route::post('/', [DonorController::class, 'store']);
        Route::get('/{id}', [DonorController::class, 'show']);
        Route::put('/{id}', [DonorController::class, 'update']);
        Route::delete('/{id}', [DonorController::class, 'destroy']);
        Route::get('/{id}/donations', [DonorController::class, 'donationHistory']);
    });

    // ==================== DONATIONS ====================
    Route::prefix('donations')->group(function () {
        Route::get('/', [DonationController::class, 'index']);
        Route::post('/', [DonationController::class, 'store']);
        Route::get('/compliance-report', [DonationController::class, 'complianceReport']);
        Route::get('/by-recipient', [DonationController::class, 'byCandidateOrList']);
        Route::get('/{id}', [DonationController::class, 'show']);
        Route::put('/{id}', [DonationController::class, 'update']);
        Route::delete('/{id}', [DonationController::class, 'destroy']);
    });

    // ==================== MEDIA REPORTS - PROTECTED WRITE ====================
    Route::prefix('media')->group(function () {
        Route::post('reports', [MediaController::class, 'storeReport']);
        Route::put('reports/{id}', [MediaController::class, 'updateReport']);
        Route::delete('reports/{id}', [MediaController::class, 'destroyReport']);
        Route::post('tags', [MediaController::class, 'storeTag']);
        Route::put('tags/{id}', [MediaController::class, 'updateTag']);
        Route::delete('tags/{id}', [MediaController::class, 'destroyTag']);
    });

    // ==================== SURVEYS - PROTECTED WRITE ====================
    Route::prefix('surveys')->group(function () {
        Route::post('/', [SurveyController::class, 'store']);
        Route::put('/{id}', [SurveyController::class, 'update']);
        Route::delete('/{id}', [SurveyController::class, 'destroy']);
        Route::post('/{surveyId}/results', [SurveyController::class, 'storeResult']);
        Route::put('/{surveyId}/results/{resultId}', [SurveyController::class, 'updateResult']);
        Route::delete('/{surveyId}/results/{resultId}', [SurveyController::class, 'destroyResult']);
    });

    // ==================== DEBATES - PROTECTED WRITE ====================
    Route::prefix('debates')->group(function () {
        Route::post('/', [DebateController::class, 'store']);
        Route::put('/{id}', [DebateController::class, 'update']);
        Route::delete('/{id}', [DebateController::class, 'destroy']);
        Route::post('/{id}/participants', [DebateController::class, 'addParticipant']);
        Route::post('/{id}/participants/{candidateId}/confirm', [DebateController::class, 'confirmParticipant']);
        Route::delete('/{id}/participants/{candidateId}', [DebateController::class, 'removeParticipant']);
    });

    // ==================== NOTIFICATIONS ====================
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::post('/', [NotificationController::class, 'store']);
        Route::get('/{id}', [NotificationController::class, 'show']);
        Route::put('/{id}', [NotificationController::class, 'update']);
        Route::delete('/{id}', [NotificationController::class, 'destroy']);
        Route::post('/{id}/send', [NotificationController::class, 'send']);
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead']);
    });

    }); // End auth:sanctum middleware group

}); // End v1 prefix group
