<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\IdentityAccess\Interfaces\Http\Controllers\AuthController;

Route::prefix('api/auth')->middleware('throttle:api')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });
});
