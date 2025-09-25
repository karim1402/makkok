<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DeliveryAuthController;

/*
|--------------------------------------------------------------------------
| Delivery API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for deliveries.
| These routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group.
|
*/

// Public routes (no authentication required)
Route::prefix('deliveries')->group(function () {
    Route::post('register', [DeliveryAuthController::class, 'register']);
    Route::post('login', [DeliveryAuthController::class, 'login']);
});

// Protected routes (authentication required)
Route::prefix('deliveries')->middleware('auth:delivery')->group(function () {
    Route::post('logout', [DeliveryAuthController::class, 'logout']);
});
