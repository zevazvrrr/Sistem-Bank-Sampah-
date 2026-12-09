<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalNasabah = User::where('role', 'nasabah')->count();
        $totalSampah  = Transaksi::sum('berat_kg') ?? 0;
        // Total saldo dihitung dari saldo aktif nasabah agar berkurang otomatis saat ada penarikan
        $totalSaldo   = User::where('role', 'nasabah')->sum('saldo') ?? 0;

        return view('admin.dashboard', compact('totalNasabah', 'totalSampah', 'totalSaldo'));
    }
}
