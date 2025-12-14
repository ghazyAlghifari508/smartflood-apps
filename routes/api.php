<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LaporanApiController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

Route::middleware('auth')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Laporan Routes
    Route::get('/laporan', [LaporanApiController::class, 'index']);
    Route::post('/laporan', [LaporanApiController::class, 'store']);
    Route::get('/laporan/{laporan}', [LaporanApiController::class, 'show']);
    Route::put('/laporan/{laporan}', [LaporanApiController::class, 'update']);
    Route::delete('/laporan/{laporan}', [LaporanApiController::class, 'destroy']);
});
