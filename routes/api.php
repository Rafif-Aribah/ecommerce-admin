<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;

Route::get('/health', function () {
    return response()->json(['status' => 'OK']);
});

// Public routes (no auth required)
Route::prefix('v1')->group(function () {
    
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::get('check', [AuthController::class, 'check']);
    });

    // Public product routes
    Route::prefix('products')->group(function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::get('/{id}', [ProductController::class, 'show']);
        Route::get('/category/{categoryId}', [ProductController::class, 'byCategory']);
        Route::get('/search/all', [ProductController::class, 'search']);
        Route::get('/top-products/list', [ProductController::class, 'topProducts']);
        Route::get('/low-stock/list', [ProductController::class, 'lowStock']);
    });

    // Public category routes
    Route::prefix('categories')->group(function () {
        Route::get('/', [CategoryController::class, 'index']);
        Route::get('/{id}', [CategoryController::class, 'show']);
    });

    // Protected routes (auth required)
    Route::middleware('auth:sanctum')->group(function () {
        
        // Auth routes
        Route::prefix('auth')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('profile', [AuthController::class, 'profile']);
            Route::put('profile', [AuthController::class, 'updateProfile']);
            Route::post('change-password', [AuthController::class, 'changePassword']);
        });

        // User order routes
        Route::prefix('orders')->group(function () {
            Route::get('/', [OrderController::class, 'userOrders']);
            Route::get('/{orderNumber}', [OrderController::class, 'show']);
            Route::post('/', [OrderController::class, 'store']);
            Route::post('/{orderNumber}/cancel', [OrderController::class, 'cancel']);
            Route::get('/statistics/summary', [OrderController::class, 'statistics']);
        });

        // Admin routes
        Route::prefix('admin/orders')->group(function () {
            Route::get('/', [OrderController::class, 'allOrders']);
            Route::put('/{orderNumber}/status', [OrderController::class, 'updateStatus']);
        });
    });
});

// Fallback for undefined routes
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint not found',
    ], 404);
});
