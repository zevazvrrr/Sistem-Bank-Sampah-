<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ModulSatuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InputSampahController;
use App\Http\Controllers\Admin\JenisSampahController;
use App\Http\Controllers\Admin\NasabahController;
use App\Http\Controllers\Admin\RiwayatTransaksiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Nasabah\PenarikanSaldoController;
use App\Http\Controllers\Nasabah\SaldoController;

// ==========================================
// ROOT REDIRECT
// ==========================================
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('nasabah.saldo');
    }
    return redirect()->route('login');
});

// ==========================================
// LOGIN ROUTES (Guest)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

// ==========================================
// REGISTRATION ROUTES (Independen)
// ==========================================
Route::get('/register', [ModulSatuController::class, 'registerForm'])->name('register');
Route::post('/register', [ModulSatuController::class, 'register'])->name('register.process');

// ==========================================
// LOGOUT ROUTE (Support POST & GET)
// ==========================================
Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])->name('logout');

// ==========================================
// ADMIN ROUTES (auth + role:admin)
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/input-sampah', [InputSampahController::class, 'index'])->name('input-sampah.index');
    Route::post('/input-sampah', [InputSampahController::class, 'store'])->name('input-sampah.store');

    Route::resource('jenis-sampah', JenisSampahController::class);
    Route::resource('nasabah', NasabahController::class);

    Route::get('/riwayat', [RiwayatTransaksiController::class, 'index'])->name('riwayat.index');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
});

// ==========================================
// NASABAH ROUTES (auth + role:nasabah)
// ==========================================
Route::middleware(['auth', 'role:nasabah'])->prefix('nasabah')->name('nasabah.')->group(function () {
    Route::get('/saldo', [SaldoController::class, 'index'])->name('saldo');
    Route::get('/penarikan', [PenarikanSaldoController::class, 'index'])->name('penarikan.index');
    Route::post('/penarikan', [PenarikanSaldoController::class, 'store'])->name('penarikan.store');
});
