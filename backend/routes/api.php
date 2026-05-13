<?php

use App\Http\Controllers\Api\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

// Public Routes (Tidak perlu token)
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes (Wajib bawa Bearer Token)
Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Endpoint untuk mengambil data user yang sedang login
    Route::get('/me', function (Request $request) {
        $user = $request->user();
        $user->roles = $user->getRoleNames();
        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    });

    // API Resource Categories
    Route::apiResource('categories', CategoryController::class);
    // API Resource Products
    Route::apiResource('products', App\Http\Controllers\Api\ProductController::class);
    // API Resource Stock Mutations
    Route::post('stock-mutations', [App\Http\Controllers\Api\StockMutationController::class, 'store']);
    // API Resource Checkout
    Route::post('checkout', [App\Http\Controllers\Api\CheckoutController::class, 'store']);
    
});