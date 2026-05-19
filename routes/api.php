<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookApiController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('books', BookApiController::class)->except(['index', 'show']);
});

Route::apiResource('books', BookApiController::class)->only(['index', 'show']);

// Route::prefix('api')->group(function () {
//     Route::apiResource('books', BookApiController::class);
// });
