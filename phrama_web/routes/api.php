<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\MetaController;
use App\Http\Controllers\Api\V1\PharmacyController;
use App\Http\Controllers\Api\V1\ViolationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/meta/districts', [MetaController::class, 'districts']);
        Route::get('/meta/violation-types', [MetaController::class, 'violationTypes']);

        Route::get('/pharmacies', [PharmacyController::class, 'index']);
        Route::get('/pharmacies/{pharmacy}', [PharmacyController::class, 'show']);
        Route::post('/pharmacies', [PharmacyController::class, 'store']);
        Route::put('/pharmacies/{pharmacy}', [PharmacyController::class, 'update']);

        Route::get('/violations', [ViolationController::class, 'index']);
    });
});
