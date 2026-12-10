<?php

namespace App\Http\Controllers;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;

use App\Models\Nasabah;
use App\Models\TransaksiSampah;

class ModulSatuController extends Controller
{
    // form login
    public function index()
    {
        return view('auth.login'); // sesuaikan nama view(login.blade.php)
    }

    // submit login
    public function login(Request $request)
    {
        // 1. validasi input
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $throttleKey = Str::transliterate(Str::lower((string) $request->input('username')) . '|' . $request->ip());

        // Cek apakah terkunci karena 3x gagal (300 detik)
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = floor($seconds / 60);
            $remainingSeconds = $seconds % 60;
            $timeText = ($minutes > 0 ? "{$minutes} menit " : '') . "{$remainingSeconds} detik";

            return back()
                ->withErrors([
                    'error' => "Terlalu banyak percobaan login gagal. Akses login dikunci selama 5 menit demi keamanan. Silakan coba lagi dalam {$timeText}.",
                ])
                ->with('lockout_seconds', $seconds)
                ->onlyInput('username');
        }

        // 2. cek username dan password ke tabel petugas
        if (Auth::attempt($credentials, $request->has('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            // login berhasil -> arahkan ke dashboard sesuai role
            $target = Auth::user()->role === 'admin' ? '/admin/dashboard' : '/nasabah/saldo';
            return redirect($target);
        }

        // 3. login gagal -> catat percobaan gagal
        RateLimiter::hit($throttleKey, 300);

        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = floor($seconds / 60);
            $remainingSeconds = $seconds % 60;
            $timeText = ($minutes > 0 ? "{$minutes} menit " : '') . "{$remainingSeconds} detik";

            return back()
                ->withErrors([
                    'error' => "Terlalu banyak percobaan login gagal. Akses login dikunci selama 5 menit demi keamanan. Silakan coba lagi dalam {$timeText}.",
                ])
                ->with('lockout_seconds', $seconds)
                ->onlyInput('username');
        }

        return back()->withErrors([
            'error' => 'Username atau password salah',
        ])->onlyInput('username');
    }

    // proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // form register
    public function registerForm(Request $request)
    {
        // Pastikan alur registrasi independen dan terlepas dari sesi akun sebelumnya
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()
            ->view('auth.register')
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
    }

    // proses register
    public function register(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'username' => 'required|string|min:3|max:50|unique:users,name',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'username.required'  => 'Username wajib diisi.',
            'username.min'       => 'Username minimal 3 karakter.',
            'username.unique'    => 'Username sudah digunakan, pilih yang lain.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Pastikan sesi lama dibersihkan
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // 2. Buat user baru dengan role nasabah dalam DB transaction (cegah race condition / duplicate entry)
        try {
            DB::transaction(function () use ($request) {
                $user = User::create([
                    'name'     => $request->username,
                    'email'    => $request->username . '@banksampah.local',
                    'password' => Hash::make($request->password),
                    'role'     => 'nasabah',
                    'saldo'    => 0,
                ]);

                Nasabah::create([
                    'user_id' => $user->id,
                    'nama'    => $user->name,
                    'no_telp' => '-',
                    'alamat'  => '-',
                    'status'  => 'aktif',
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            return back()
                ->withErrors(['username' => 'Username sudah digunakan, pilih yang lain.'])
                ->onlyInput('username');
        } catch (\Throwable $e) {
            Log::error('Gagal registrasi akun nasabah', ['error' => $e->getMessage()]);

            return back()
                ->withErrors(['username' => 'Terjadi kesalahan saat mendaftarkan akun. Silakan coba lagi.'])
                ->onlyInput('username');
        }

        // 3. Alur login dan registrasi independen: arahkan ke login dengan pesan sukses
        return redirect()->route('login')
            ->with('success', 'Akun berhasil dibuat! Silakan masuk dengan akun baru Anda.');
    }

    // dashboard
    public function dashboard()
    {
        // Data dari database
        $totalNasabah    = Nasabah::count();
        $nasabahAktif    = Nasabah::where('status', 'aktif')->count();

        // Data transaksi dari tabel transaksi_sampah
        $totalTransaksi  = TransaksiSampah::count();
        $totalSampah     = TransaksiSampah::sum('berat_kg');   // total berat (kg) semua transaksi
        $totalSaldo      = TransaksiSampah::sum('subtotal');   // total nilai rupiah semua transaksi

        // 5 nasabah terbaru untuk tabel
        $nasabahTerbaru = Nasabah::orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard', compact(
            'totalNasabah',
            'nasabahAktif',
            'totalTransaksi',
            'totalSampah',
            'totalSaldo',
            'nasabahTerbaru'
        ));
    }
}