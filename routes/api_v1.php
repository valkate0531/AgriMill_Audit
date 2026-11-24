<?php

use App\Http\Controllers\Api\V1\AuditLogController;
use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('v1.login');

    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('v1.logout');
        Route::post('/refresh', [AuthController::class, 'refresh'])->name('v1.refresh');
        Route::get('/me', [AuthController::class, 'me'])->name('v1.me');

        Route::apiResource('audit-logs', AuditLogController::class)->only(['index', 'show']);
    });
});
