<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\StudentApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/login', [AuthApiController::class, 'login']);

    Route::middleware('api.token')->group(function (): void {
        Route::post('/auth/logout', [AuthApiController::class, 'logout']);

        Route::get('/students', [StudentApiController::class, 'index']);
        Route::get('/students/{student}', [StudentApiController::class, 'show']);

        Route::middleware('role:admin')->group(function (): void {
            Route::post('/students', [StudentApiController::class, 'store']);
            Route::put('/students/{student}', [StudentApiController::class, 'update']);
            Route::delete('/students/{student}', [StudentApiController::class, 'destroy']);
        });
    });
});
