<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Campaign\CampaignMaterialController;
use App\Http\Controllers\Campaign\CampaignEventController;
use App\Http\Controllers\API\V1\Campaign\DonationController;

Route::prefix('v1')->group(function () {
    // campaign materials & events (authenticated)
    Route::apiResource('campaign-materials', CampaignMaterialController::class)->middleware('auth:sanctum');
    Route::apiResource('campaign-events', CampaignEventController::class)->middleware('auth:sanctum');

    // donations - list & show publicly accessible to authenticated users; create/destroy require Election Manager or Admin
    Route::get('donations', [DonationController::class, 'index']);
    Route::get('donations/{id}', [DonationController::class, 'show']);

    Route::middleware(['auth:sanctum', \App\Http\Middleware\EnsureHasRole::class . ':Election Manager|Admin'])->group(function () {
        Route::post('donations', [DonationController::class, 'store']);
        Route::delete('donations/{id}', [DonationController::class, 'destroy']);
    });
});
