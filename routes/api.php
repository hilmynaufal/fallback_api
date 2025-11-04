<?php

use App\Http\Controllers\Api\ImagePathController;
use App\Http\Controllers\Api\OtpController;
use Illuminate\Support\Facades\Route;

Route::prefix('image-paths')->group(function () {
    Route::get('/', [ImagePathController::class, 'index']);
    Route::get('/user/{id_user}', [ImagePathController::class, 'getByUser']);
    Route::get('/{id}', [ImagePathController::class, 'show']);
    Route::post('/', [ImagePathController::class, 'store']);
    Route::put('/{id}', [ImagePathController::class, 'update']);
    Route::patch('/{id}', [ImagePathController::class, 'update']);
    Route::delete('/{id}', [ImagePathController::class, 'destroy']);
});

Route::prefix('otp')->group(function () {
    Route::post('/send', [OtpController::class, 'send']);
    Route::post('/verify', [OtpController::class, 'verify']);
});
