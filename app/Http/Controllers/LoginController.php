<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $remember = $request->boolean('remember');

        if (Auth::attempt(['name' => $request->username, 'password' => $request->password], $remember)) {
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

    private function redirectByRole(): string
    {
        if (Auth::user()->role === 'admin') {
            return '/admin/dashboard';
        }

        return '/nasabah/saldo';
    }
}
