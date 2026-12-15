<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ItemApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('unity')->group(function () {
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/login', [AuthApiController::class, 'login']);
});

Route::apiResource('markers', ItemApiController::class);