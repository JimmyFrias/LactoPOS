<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\SaleApiController;
use App\Http\Controllers\Api\SyncApiController;

Route::post('/login', [AuthController::class, 'apiLogin']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/products', [ProductApiController::class, 'index']);
    Route::get('/products/{product}', [ProductApiController::class, 'show']);

    Route::post('/sales', [SaleApiController::class, 'store']);
    Route::get('/sales', [SaleApiController::class, 'index']);
    Route::get('/sales/{sale}', [SaleApiController::class, 'show']);

    Route::post('/sync', [SyncApiController::class, 'sync']);
    Route::get('/sync/status', [SyncApiController::class, 'status']);
});
