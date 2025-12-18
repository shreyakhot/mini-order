<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'log.request', 'throttle:api'])->group(function () {
    Route::apiResource('products', ProductController::class);
    Route::get('products/popular', [ProductController::class, 'popular']); // cached
    Route::post('products/{product}/upload', [ProductController::class, 'uploadImage']);
    Route::apiResource('orders', OrderController::class);
    Route::post('logout', [AuthController::class, 'logout']);
});
