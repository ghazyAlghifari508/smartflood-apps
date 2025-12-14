<?php

use Illuminate\Support\Facades\Route;
use Modules\Laporan\Http\Controllers\LaporanController;

Route::middleware('auth')->prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('index');
    Route::get('create', [LaporanController::class, 'create'])->name('create');
    Route::post('/', [LaporanController::class, 'store'])->name('store');
    Route::get('{laporan}', [LaporanController::class, 'show'])->name('show');
    Route::get('{laporan}/edit', [LaporanController::class, 'edit'])->name('edit');
    Route::put('{laporan}', [LaporanController::class, 'update'])->name('update');
    Route::delete('{laporan}', [LaporanController::class, 'destroy'])->name('destroy');
});
