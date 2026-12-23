<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AuthenticationController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin'], function () {
    Route::apiResource('products', ProductController::class)->except('index', 'show');
});

Route::prefix('auth')->group(function () {
    Route::middleware(['guest:sanctum'])->group(function () {
        Route::post('register', [AuthenticationController::class, 'register']);
        Route::post('login', [AuthenticationController::class, 'login']);
    });

    Route::post('logout', [AuthenticationController::class, 'logout'])->middleware('auth:sanctum');
});
