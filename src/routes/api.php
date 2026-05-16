<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ContestantController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\PaymentWebhookController;
use App\Http\Controllers\Api\V1\RankingController;
use App\Http\Controllers\Api\V1\RegistrationController;
use App\Http\Controllers\Api\V1\ScoreController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    // Public
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login',    [AuthController::class, 'login']);
    Route::get('events',          [EventController::class, 'index']);
    Route::get('events/{slug}',   [EventController::class, 'show']);
    Route::get('events/{slug}/rankings', [RankingController::class, 'index']);

    // Webhooks
    Route::post('webhooks/midtrans', [PaymentWebhookController::class, 'midtrans']);

    // Auth-protected
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me',     [AuthController::class, 'me']);
        Route::post('auth/logout',[AuthController::class, 'logout']);

        Route::apiResource('contestants',   ContestantController::class);
        Route::get('registrations',         [RegistrationController::class, 'index']);
        Route::post('events/{event}/registrations', [RegistrationController::class, 'store']);
        Route::get('registrations/{registration}',  [RegistrationController::class, 'show']);

        Route::middleware('role:judge|super-admin')
            ->post('events/{event}/scores', [ScoreController::class, 'store']);
    });
});
