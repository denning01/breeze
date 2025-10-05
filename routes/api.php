<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. 
| These routes are loaded by the RouteServiceProvider within a group
| which is assigned the "api" middleware group.
|
*/

// ----------------------
// Public API routes
// ----------------------

// List all products (no authentication required)
Route::get('/products', [ProductController::class, 'apiIndex']);

// ----------------------
// Authenticated API routes
// ----------------------
Route::middleware('auth:sanctum')->group(function () {

    // Create a new order
    Route::post('/orders', [OrderController::class, 'apiStore']);

    // Optionally, you can add more protected routes here in the future
    // Route::get('/orders', [OrderController::class, 'apiIndex']);
});
