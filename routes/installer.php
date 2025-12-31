<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InstallerController;

// Installer routes - only accessible if not installed
Route::middleware('installer')->group(function () {
    Route::get('/install', [InstallerController::class, 'welcome'])->name('installer.welcome');
    Route::post('/install', [InstallerController::class, 'install'])->name('installer.install');
    Route::get('/install/complete', [InstallerController::class, 'complete'])->name('installer.complete');
});