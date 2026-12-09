<?php

namespace App\Http\Controllers\Nasabah;

use App\Http\Controllers\Controller;
use App\Models\PenarikanSaldo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PenarikanSaldoController extends Controller
{
    public const MIN_PENARIKAN = 10000;

    public function index(Request $request)
    {
        $user = Auth::user();
        $user->load('nasabah');

        // Ambil riwayat penarikan hanya milik user yang sedang login (mencegah IDOR)
        $riwayatPenarikan = PenarikanSaldo::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $totalDitarik = $riwayatPenarikan->where('status', 'berhasil')->sum('jumlah');

        if (! view()->exists('nasabah.penarikan')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'user'              => $user,
                    'riwayatPenarikan'  => $riwayatPenarikan,
                    'totalDitarik'      => $totalDitarik,
                    'min_penarikan'     => self::MIN_PENARIKAN,
                ]);
            }

            return redirect()
                ->route('nasabah.saldo')
                ->with('error', 'Tampilan halaman penarikan saldo (nasabah/penarikan.blade.php) belum terpasang pada branch ini.');
        }

        return view('nasabah.penarikan', compact('user', 'riwayatPenarikan', 'totalDitarik'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $user->load('nasabah');

        // Prosedur 1: Pastikan akun nasabah berstatus aktif
        if ($user->nasabah && $user->nasabah->status === 'tidak_aktif') {
            return back()
                ->with('error', 'Akun Anda berstatus Tidak Aktif sehingga tidak dapat melakukan penarikan saldo.')
                ->withInput($request->except('password'));
        }

        // Prosedur 2: Validasi nominal, metode (hanya tunai), dan password konfirmasi
        $request->validate([
            'jumlah'     => 'required|numeric|min:' . self::MIN_PENARIKAN . '|max:999999999999.99',
            'metode'     => 'required|in:tunai',
            'keterangan' => 'nullable|string|max:255',
            'password'   => 'required|string',
        ], [
            'jumlah.required'   => 'Nominal penarikan wajib diisi.',
            'jumlah.numeric'    => 'Nominal penarikan harus berupa angka yang valid.',
            'jumlah.min'        => 'Minimal penarikan saldo adalah Rp ' . number_format(self::MIN_PENARIKAN, 0, ',', '.') . '.',
            'jumlah.max'        => 'Nominal penarikan melebihi batas maksimum sistem.',
            'metode.required'   => 'Pilih metode pencairan terlebih dahulu.',
            'metode.in'         => 'Saat ini hanya metode penarikan tunai yang tersedia. Penarikan via transfer belum didukung.',
            'password.required' => 'Password akun wajib diisi untuk konfirmasi keamanan.',
        ]);

        // Prosedur 3: Verifikasi password pemilik akun
        if (! Hash::check((string) $request->password, $user->password)) {
            return back()
                ->withErrors(['password' => 'Password konfirmasi tidak sesuai dengan akun Anda.'])
                ->withInput($request->except('password'));
        }

        $jumlah = round((float) $request->jumlah, 2);
        $keterangan = trim((string) $request->keterangan);
        $kodePenarikan = 'WD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        try {
            DB::transaction(function () use ($user, $jumlah, $keterangan, $kodePenarikan) {
                // Kunci baris user untuk mencegah race condition / double withdraw
                $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();

                if ((float) $lockedUser->saldo < $jumlah) {
                    throw new \DomainException('Saldo Anda tidak mencukupi untuk penarikan sebesar Rp ' . number_format($jumlah, 0, ',', '.') . '.');
                }

                $lockedUser->decrement('saldo', $jumlah);

                PenarikanSaldo::create([
                    'user_id'        => $lockedUser->id,
                    'kode_penarikan' => $kodePenarikan,
                    'jumlah'         => $jumlah,
                    'metode'         => 'tunai',
                    'keterangan'     => $keterangan !== '' ? $keterangan : 'Penarikan Tunai di Loket',
                    'status'         => 'berhasil',
                    'tanggal'        => now()->toDateString(),
                ]);
            });
        } catch (\DomainException $e) {
            return back()
                ->withErrors(['jumlah' => $e->getMessage()])
                ->withInput($request->except('password'));
        } catch (\Throwable $e) {
            Log::error('Gagal memproses penarikan saldo nasabah', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Terjadi kesalahan saat memproses penarikan saldo. Silakan coba lagi.')
                ->withInput($request->except('password'));
        }

        return redirect()
            ->route('nasabah.penarikan.index')
            ->with('success', 'Penarikan tunai sebesar Rp ' . number_format($jumlah, 0, ',', '.') . ' berhasil diproses! Kode Penarikan: ' . $kodePenarikan . '.');
    }
}
