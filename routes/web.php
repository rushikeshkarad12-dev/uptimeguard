<?php

use App\Http\Controllers\MonitorController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [MonitorController::class, 'index'])->name('dashboard');

    Route::post('/monitors', [MonitorController::class, 'store'])->name('monitors.store');
    Route::get('/monitors/{monitor}', [MonitorController::class, 'show'])->name('monitors.show');
    Route::put('/monitors/{monitor}', [MonitorController::class, 'update'])->name('monitors.update');
    Route::delete('/monitors/{monitor}', [MonitorController::class, 'destroy'])->name('monitors.destroy');
});

require __DIR__.'/settings.php';
