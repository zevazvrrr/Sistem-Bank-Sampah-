<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController; // Wajib ditambahkan di Laravel 11
use App\Http\Controllers\ShuttleController;

Route::get('/shuttles/export-pdf', [ShuttleController::class, 'exportPdf'])->name('shuttles.exportPdf');
Route::get('/', [PageController::class, 'index']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/layanan-kami', [PageController::class, 'service']);
Route::resource('shuttles', ShuttleController::class);