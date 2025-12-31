<?php

use Illuminate\Support\Facades\Route;

// Test route to verify application is working
Route::get('api/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API is working',
        'timestamp' => now(),
        'swagger_route' => route('l5-swagger.v1.api'),
        'docs_exist' => file_exists(storage_path('api-docs/v1/api-docs.json')),
        'docs_size' => file_exists(storage_path('api-docs/v1/api-docs.json')) ? filesize(storage_path('api-docs/v1/api-docs.json')) : 0
    ]);
});