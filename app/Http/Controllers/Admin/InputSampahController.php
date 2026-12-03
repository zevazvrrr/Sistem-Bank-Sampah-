<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSampah;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InputSampahController extends Controller
{
    public function index()
    {
        // Hanya tampilkan nasabah yang berstatus aktif
        $nasabah = User::where('role', 'nasabah')
            ->where(function ($query) {
                $query->whereDoesntHave('nasabah')
                      ->orWhereHas('nasabah', function ($q) {
                          $q->where('status', 'aktif');
                      });
            })
            ->orderBy('name', 'asc')
            ->get();

        $jenisSampah = JenisSampah::orderBy('nama', 'asc')->get();

        return view('admin.input_sampah', compact('nasabah', 'jenisSampah'));
    }

    public function store(Request $request)
    {
        // Validasi batas numerik berat_kg sesuai kapasitas kolom DECIMAL(8,2) -> maks 999999.99
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'berat_kg'        => 'required|numeric|min:0.01|max:999999.99',
        ], [
            'user_id.required'         => 'Pilih nasabah terlebih dahulu.',
            'jenis_sampah_id.required' => 'Pilih jenis sampah terlebih dahulu.',
            'berat_kg.required'        => 'Berat sampah wajib diisi.',
            'berat_kg.numeric'         => 'Berat sampah harus berupa angka yang valid.',
            'berat_kg.min'             => 'Berat minimal 0.01 kg.',
            'berat_kg.max'             => 'Berat maksimal yang diperbolehkan adalah 999.999,99 kg.',
        ]);

        $user = User::with('nasabah')->findOrFail($request->user_id);
        if ($user->nasabah && $user->nasabah->status === 'tidak_aktif') {
            return back()->with('error', 'Nasabah ini berstatus Tidak Aktif dan tidak dapat menerima setoran baru.')->withInput();
        }

        $jenis = JenisSampah::findOrFail($request->jenis_sampah_id);
        $beratKg = round((float) $request->berat_kg, 2);
        $totalHarga = round($beratKg * (float) $jenis->harga_per_kg, 2);

        // Cegah overflow pada kolom DECIMAL(14,2) untuk total_harga & saldo user
        $maxDecimal14 = 999999999999.99;
        if ($totalHarga > $maxDecimal14 || ((float) $user->saldo + $totalHarga) > $maxDecimal14) {
            return back()
                ->withErrors(['berat_kg' => 'Total nilai transaksi atau akumulasi saldo melebihi batas maksimum sistem.'])
                ->withInput();
        }

        try {
            DB::transaction(function () use ($request, $jenis, $beratKg, $totalHarga) {
                // Simpan transaksi
                Transaksi::create([
                    'user_id'         => $request->user_id,
                    'jenis_sampah_id' => $jenis->id,
                    'berat_kg'        => $beratKg,
                    'total_harga'     => $totalHarga,
                    'tanggal'         => now()->toDateString(),
                ]);

                // Tambah saldo nasabah di tabel users
                $targetUser = User::findOrFail($request->user_id);
                $targetUser->increment('saldo', $totalHarga);
            });
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan transaksi input sampah', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Terjadi kesalahan saat menyimpan transaksi. Silakan periksa kembali data yang dimasukkan.')
                ->withInput();
        }

        return redirect()->route('admin.input-sampah.index')->with('success', 'Transaksi sampah berhasil disimpan dan saldo nasabah bertambah.');
    }
}
