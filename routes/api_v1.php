<?php

use App\Http\Controllers\Api\V1\AuditLogController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\UserAuditLogsController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::post('/refresh', [AuthController::class, 'refresh'])->name('refresh');
        Route::get('/me', [AuthController::class, 'me'])->name('me');

        Route::apiResource('audit-logs', AuditLogController::class);
        Route::put('audit-logs/{audit_log}', [AuditLogController::class, 'replace'])->name('audit-logs.replace');

        Route::apiResource('users', UserController::class);
        Route::apiResource('users.audit-logs', UserAuditLogsController::class)->except(['show']);
        Route::put('users/{user}/audit-logs/{audit_log}', [UserAuditLogsController::class, 'replace'])->name('users.audit-logs.replace');
    });
});
