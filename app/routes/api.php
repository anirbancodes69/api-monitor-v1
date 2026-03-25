<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EndpointController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

     Route::middleware('auth:sanctum')->group(function () {

        Route::post('/endpoints', [EndpointController::class, 'store']);
        Route::get('/endpoints', [EndpointController::class, 'index']);

    });
});
