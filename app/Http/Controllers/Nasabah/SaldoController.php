<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class SaldoController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Data HARUS diambil dari Auth::id() demi keamanan, bukan dari parameter URL
        $riwayatTransaksi = Transaksi::with('jenisSampah')
            ->where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $totalSaldo = $riwayatTransaksi->sum('total_harga');
        $totalBerat = $riwayatTransaksi->sum('berat_kg');

        return view('nasabah.saldo', compact('user', 'riwayatTransaksi', 'totalSaldo', 'totalBerat'));
    }
}
