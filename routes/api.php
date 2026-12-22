<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ZbsController;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin'], function () {
    Route::apiResource('products', ProductController::class)->except('index', 'show');
});
