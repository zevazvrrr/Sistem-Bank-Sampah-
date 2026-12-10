<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        // Gabungkan count & sum saldo nasabah dalam 1 query agar lebih cepat
        $nasabahStats = User::where('role', 'nasabah')
            ->selectRaw('COUNT(*) as total_nasabah, COALESCE(SUM(saldo), 0) as total_saldo')
            ->first();

        $totalNasabah = (int) ($nasabahStats->total_nasabah ?? 0);
        $totalSaldo   = (float) ($nasabahStats->total_saldo ?? 0);
        $totalSampah  = (float) (Transaksi::sum('berat_kg') ?? 0);

        return view('admin.dashboard', compact('totalNasabah', 'totalSampah', 'totalSaldo'));
    }
}
