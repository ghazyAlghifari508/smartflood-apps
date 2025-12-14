<?php

use Illuminate\Support\Facades\Route;
use Modules\Laporan\Http\Controllers\LaporanController;

Route::middleware(['auth'])->prefix('v1')->group(function () {
    Route::apiResource('laporans', LaporanController::class)->names('laporan');
});
