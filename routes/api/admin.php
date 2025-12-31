<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\{
    AuthController,
    DashboardController,
    UserController,
    RoleController,
    AnalyticsController
};

// Admin Authentication Routes
Route::prefix('v1/admin')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    
    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'profile']);
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::apiResource('users', UserController::class);
    });
});