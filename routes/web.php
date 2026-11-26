<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController; // Wajib ditambahkan di Laravel 11
use App\Http\Controllers\ShuttleController;

Route::get('/shuttles/export-pdf', [ShuttleController::class, 'exportPdf'])->name('shuttles.exportPdf');
Route::get('/', [PageController::class, 'index']);
Route::get('/about', [PageController::class, 'about']);
<<<<<<< HEAD
Route::get('/layanan-kita', [PageController::class, 'service']);
=======
Route::get('/service', [PageController::class, 'service']);
>>>>>>> c5a88cbe4f14cf8e4ffc12f055b16c3f79fa7a08
Route::resource('shuttles', ShuttleController::class);