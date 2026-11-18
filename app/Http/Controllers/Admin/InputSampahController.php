<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSampah;
use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'berat_kg'        => 'required|numeric|min:0.01',
        ], [
            'user_id.required'         => 'Pilih nasabah terlebih dahulu.',
            'jenis_sampah_id.required' => 'Pilih jenis sampah terlebih dahulu.',
            'berat_kg.required'        => 'Berat sampah wajib diisi.',
            'berat_kg.min'             => 'Berat minimal 0.01 kg.',
        ]);

        $user = User::with('nasabah')->findOrFail($request->user_id);
        if ($user->nasabah && $user->nasabah->status === 'tidak_aktif') {
            return back()->with('error', 'Nasabah ini berstatus Tidak Aktif dan tidak dapat menerima setoran baru.')->withInput();
        }

        DB::transaction(function () use ($request, $user) {
            $jenis = JenisSampah::findOrFail($request->jenis_sampah_id);
            $totalHarga = $request->berat_kg * $jenis->harga_per_kg;

            // Simpan transaksi
            Transaksi::create([
                'user_id'         => $request->user_id,
                'jenis_sampah_id' => $jenis->id,
                'berat_kg'        => $request->berat_kg,
                'total_harga'     => $totalHarga,
                'tanggal'         => now()->toDateString(),
            ]);

            // Tambah saldo nasabah di tabel users
            $user = User::findOrFail($request->user_id);
            $user->increment('saldo', $totalHarga);
        });

        return redirect()->route('admin.input-sampah.index')->with('success', 'Transaksi sampah berhasil disimpan dan saldo nasabah bertambah.');
    }
}
