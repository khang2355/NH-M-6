<?php

use App\Http\Controllers\Api\ApiCategoryController;
use App\Http\Controllers\Api\ApiOrderController;
use App\Http\Controllers\Api\ApiProductController;
use App\Http\Controllers\Api\ApiUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API routes
Route::get('/products', [ApiProductController::class, 'index']);
Route::get('/products/{id}', [ApiProductController::class, 'show']);
Route::get('/categories', [ApiCategoryController::class, 'index']);
Route::get('/categories/{id}', [ApiCategoryController::class, 'show']);

// Protected API routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // User routes
    Route::get('/profile', [ApiUserController::class, 'profile']);
    Route::put('/profile', [ApiUserController::class, 'updateProfile']);
    
    // Order routes
    Route::get('/orders', [ApiOrderController::class, 'index']);
    Route::get('/orders/{id}', [ApiOrderController::class, 'show']);
    Route::post('/orders', [ApiOrderController::class, 'store']);
    Route::post('/orders/{id}/cancel', [ApiOrderController::class, 'cancel']);
});

// Admin API routes (require admin role)
Route::middleware(['auth:sanctum', 'api.admin'])->group(function () {
    // Admin product management
    Route::post('/admin/products', [ApiProductController::class, 'store']);
    Route::put('/admin/products/{id}', [ApiProductController::class, 'update']);
    Route::delete('/admin/products/{id}', [ApiProductController::class, 'destroy']);
    
    // Admin category management
    Route::post('/admin/categories', [ApiCategoryController::class, 'store']);
    Route::put('/admin/categories/{id}', [ApiCategoryController::class, 'update']);
    Route::delete('/admin/categories/{id}', [ApiCategoryController::class, 'destroy']);
    
    // Admin order management
    Route::put('/admin/orders/{id}/status', [ApiOrderController::class, 'updateStatus']);
    Route::put('/admin/orders/{id}/payment', [ApiOrderController::class, 'confirmPayment']);
    
    // Admin user management
    Route::get('/admin/users', [ApiUserController::class, 'index']);
    Route::post('/admin/users', [ApiUserController::class, 'store']);
    Route::put('/admin/users/{id}', [ApiUserController::class, 'update']);
    Route::delete('/admin/users/{id}', [ApiUserController::class, 'destroy']);
});
