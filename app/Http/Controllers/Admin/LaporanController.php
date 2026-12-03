<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date',
        ]);

        $tanggalMulai = $request->query('tanggal_mulai', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->query('tanggal_akhir', now()->toDateString());

        $transaksi = Transaksi::with(['user', 'jenisSampah'])
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalBerat = $transaksi->sum('berat_kg');
        $totalPendapatan = $transaksi->sum('total_harga');

        return view('admin.laporan', compact('transaksi', 'tanggalMulai', 'tanggalAkhir', 'totalBerat', 'totalPendapatan'));
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date',
        ]);

        $tanggalMulai = $request->query('tanggal_mulai', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->query('tanggal_akhir', now()->toDateString());

        $transaksi = Transaksi::with(['user', 'jenisSampah'])
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalAkhir])
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalBerat = $transaksi->sum('berat_kg');
        $totalPendapatan = $transaksi->sum('total_harga');

        if (class_exists(Pdf::class)) {
            $pdf = Pdf::loadView('admin.laporan_pdf', compact('transaksi', 'tanggalMulai', 'tanggalAkhir', 'totalBerat', 'totalPendapatan'));
            return $pdf->download('laporan-transaksi-' . $tanggalMulai . '-sd-' . $tanggalAkhir . '.pdf');
        }

        return view('admin.laporan_pdf', compact('transaksi', 'tanggalMulai', 'tanggalAkhir', 'totalBerat', 'totalPendapatan'));
    }
}
