<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Include auth routes
require __DIR__.'/api/auth.php';

// AI Content Generation
Route::post('/ai/generate-content', [App\Http\Controllers\AIContentController::class, 'generateContent']);

// Include role-specific API routes
require __DIR__.'/api/admin.php';
require __DIR__.'/api/customer.php';
require __DIR__.'/api/instructor.php';
require __DIR__.'/api/vendor.php';