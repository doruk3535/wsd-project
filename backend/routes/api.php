<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\ShortLinkController;
use App\Http\Controllers\Api\RestaurantController;

Route::get('/health', HealthController::class);

Route::prefix('78741/v1')->group(function () {
    Route::get('restaurants/nearby', [RestaurantController::class, 'nearby']);
    Route::apiResource('restaurants', RestaurantController::class);

    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('short-links', ShortLinkController::class)
        ->only(['index', 'store', 'show']);
});
