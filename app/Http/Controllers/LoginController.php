<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect($this->redirectByRole());
        }

        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $throttleKey = $this->throttleKey($request);

        // 1. Cek apakah batas percobaan login telah tercapai (3 kali gagal -> kunci 5 menit / 300 detik)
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

        $remember = $request->boolean('remember');

        if (Auth::attempt(['name' => $request->username, 'password' => $request->password], $remember)) {
            // Login berhasil -> Bersihkan hitungan rate limiter
            RateLimiter::clear($throttleKey);

            $user = Auth::user();

            // Pengecekan status keaktifan akun nasabah
            if ($user->role === 'nasabah' && $user->nasabah && $user->nasabah->status === 'tidak_aktif') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors(['error' => 'Akun Anda sedang dinonaktifkan oleh pengelola. Silakan hubungi admin Bank Sampah.'])
                    ->onlyInput('username');
            }

            $request->session()->regenerate();
            return redirect($this->redirectByRole());
        }

        // Login gagal -> Catat kegagalan dengan masa kedaluwarsa 300 detik (5 menit)
        RateLimiter::hit($throttleKey, 300);

        // Jika setelah kegagalan ini batas langsung tercapai (kegagalan ke-3)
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

        return back()
            ->withErrors(['error' => 'Username atau password salah.'])
            ->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
    }

    /**
     * Dapatkan kunci throttling berdasarkan kombinasi identitas login dan IP address.
     */
    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower((string) $request->input('username')) . '|' . $request->ip());
    }

    private function redirectByRole(): string
    {
        if (Auth::user()->role === 'admin') {
            return '/admin/dashboard';
        }

        return '/nasabah/saldo';
    }
}
