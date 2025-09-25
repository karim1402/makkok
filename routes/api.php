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

// Include all guard-specific route files
require __DIR__.'/api/users.php';
require __DIR__.'/api/admins.php';
require __DIR__.'/api/stores.php';
require __DIR__.'/api/deliveries.php';
