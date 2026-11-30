<?php

use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('products', [ProductController::class, 'index']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('products', ProductController::class)
            ->only(['store', 'update']);
    });
});
