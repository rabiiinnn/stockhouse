<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\SaleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function (): void {
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/user', fn (Request $request) => $request->user());
        Route::apiResource('products', ProductController::class)->names('api.v1.products');
        Route::apiResource('customers', CustomerController::class)->names('api.v1.customers');
        Route::apiResource('sales', SaleController::class)->only(['index', 'store', 'show'])->names('api.v1.sales');
    });
});
