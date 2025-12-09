<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\WebhookController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\AuthUserController;


Route::middleware(['auth', 'attach.shop'])->group(function () {
    Route::get('/products', [ProductApiController::class, 'index']);
    Route::get('/orders', [OrderApiController::class, 'index']);
});

Route::middleware('auth')->get('/me', [AuthUserController::class, 'getCurrentUser']);


