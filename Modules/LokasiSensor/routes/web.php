<?php

use Illuminate\Support\Facades\Route;
use Modules\LokasiSensor\Http\Controllers\LokasiSensorController;

Route::middleware(['auth', 'admin'])->prefix('lokasi')->name('lokasi.')->group(function () {
    Route::get('/', [LokasiSensorController::class, 'index'])->name('index');
    Route::get('create', [LokasiSensorController::class, 'create'])->name('create');
    Route::post('/', [LokasiSensorController::class, 'store'])->name('store');
    Route::get('{lokasiSensor}', [LokasiSensorController::class, 'show'])->name('show');
    Route::get('{lokasiSensor}/edit', [LokasiSensorController::class, 'edit'])->name('edit');
    Route::put('{lokasiSensor}', [LokasiSensorController::class, 'update'])->name('update');
    Route::delete('{lokasiSensor}', [LokasiSensorController::class, 'destroy'])->name('destroy');
});
