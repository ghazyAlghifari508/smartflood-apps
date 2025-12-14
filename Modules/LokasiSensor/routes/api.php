<?php

use Illuminate\Support\Facades\Route;
use Modules\LokasiSensor\Http\Controllers\LokasiSensorController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('lokasisensors', LokasiSensorController::class)->names('lokasisensor');
});
