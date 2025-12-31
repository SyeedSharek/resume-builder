<?php

use Illuminate\Support\Facades\Route;

// Test route to verify duplicate functionality
Route::post('test-duplicate/{id}', function($id) {
    return response()->json([
        'success' => true,
        'message' => 'Test duplicate route works',
        'id' => $id,
        'method' => request()->method()
    ]);
})->name('test.duplicate');