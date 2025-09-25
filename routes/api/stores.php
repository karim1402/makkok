<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StoreAuthController;

/*
|--------------------------------------------------------------------------
| Store API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for stores.
| These routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group.
|
*/

// Public routes (no authentication required)
Route::prefix('stores')->group(function () {
    Route::post('register', [StoreAuthController::class, 'register']);
    Route::post('login', [StoreAuthController::class, 'login']);
});

// Protected routes (authentication required)
Route::prefix('stores')->middleware('auth:store')->group(function () {
    Route::post('logout', [StoreAuthController::class, 'logout']);
});
