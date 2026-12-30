<?php

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'admin',
    'middleware' => ['auth:sanctum', 'can:admin-access']
], function () {
    Route::apiResource('products', AdminProductController::class)->whereNumber('product');
    Route::apiResource('orders', AdminOrderController::class)->except('destroy', 'store')->whereNumber('order');

    Route::apiResource('products/{product}/images', ProductImageController::class)->only('store', 'destroy')->scoped();
    Route::patch('products/{product}/images/{image:id}/main', [ProductImageController::class, 'update'])->name('admin.products.images.set-main');
});

Route::prefix('auth')->group(function () {
    Route::middleware(['guest:sanctum'])->group(function () {
        Route::post('register', [AuthenticationController::class, 'register']);
        Route::post('login', [AuthenticationController::class, 'login']);
    });

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('user', [AuthenticationController::class, 'user']);
        Route::post('logout', [AuthenticationController::class, 'logout']);
    });
});

Route::apiResource('orders', OrderController::class)
    ->except('destroy', 'update')
    ->middleware(['auth:sanctum'])
    ->whereNumber('order');

Route::apiResource('products', ProductController::class)->only('index', 'show')->whereNumber('product');
