<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Bank Sampah</title>
<link rel="stylesheet" href="{{ asset('login.css') }}">
@auth
<script nonce="{{ Vite::cspNonce() }}">
  // Jika masih ada sesi login aktif, tolak akses ke halaman login dan kembalikan ke dashboard
  window.location.replace("{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('nasabah.saldo') }}");
</script>
@endauth
</head>
<body>

  <div class="login-card">
    <div class="login-logo">
      <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="white" stroke-width="2">
        <path d="M7 3 3 7l4 4"/><path d="M3 7h11a5 5 0 0 1 5 5v1"/>
        <path d="m17 21 4-4-4-4"/><path d="M21 17H10a5 5 0 0 1-5-5v-1"/>
      </svg>
    </div>

    <h1 class="login-title">BANK SAMPAH</h1>
    <p class="login-subtitle">Layanan Bank Sampah Terpadu</p>

    @if (session('success'))
      <div style="background:#d1fae5;color:#065f34;border-radius:6px;padding:12px 16px;font-size:14px;font-weight:600;margin-bottom:18px;">
        {{ session('success') }}
      </div>
    @endif

    @if ($errors->has('error'))
      <div class="alert-error" id="login-error-alert" @if(session('lockout_seconds')) data-lockout="{{ session('lockout_seconds') }}" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/>
        </svg>
        <div style="flex: 1;">
          <div id="login-error-message">{{ $errors->first('error') }}</div>
          @if(session('lockout_seconds'))
            <div id="lockout-countdown-box" style="margin-top: 6px; font-size: 13px; font-weight: 500; opacity: 0.95;">
              Waktu tunggu tersisa: <span id="countdown-timer" style="font-weight: 700;">{{ floor(session('lockout_seconds') / 60) }} menit {{ session('lockout_seconds') % 60 }} detik</span>
            </div>
          @endif
        </div>
      </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST" autocomplete="off" id="form-login">
      @csrf
      <div class="form-group">
        <label for="username">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
          Username
        </label>
        <input type="text" id="username" name="username" placeholder="Masukkan username" value="{{ old('username') }}" required>
      </div>

      <div class="form-group">
        <div class="label-row">
          <label for="password">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
            Password
          </label>
        </div>
        <div class="input-wrap">
          <input type="password" id="password" name="password" placeholder="Masukkan password" required>
          <button type="button" class="toggle-pass" id="btn-toggle-password" aria-label="Lihat Password">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1.5 12S5 5 12 5s10.5 7 10.5 7-3.5 7-10.5 7S1.5 12 1.5 12Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>

      <label class="remember-row">
        <input type="checkbox" name="remember">
        Ingat saya di perangkat ini
      </label>

      <button type="submit" class="btn-login" id="btn-submit-login">
        Masuk ke Sistem
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="white" stroke-width="2"><path d="M14 4h6v16h-6"/><path d="M10 17l5-5-5-5"/><path d="M15 12H4"/></svg>
      </button>
    </form>

    <hr class="divider">

    <p class="signup-text">Belum memiliki akun Nasabah?</p>
    <a href="{{ route('register') }}" class="btn-register">Daftar Akun Baru</a>
  </div>

  <p class="footer-copy">&copy; 2026 Bank Sampah System</p>

<script nonce="{{ Vite::cspNonce() }}">
document.addEventListener('DOMContentLoaded', function () {
  // Toggle visibility password tanpa event inline (CSP Compliant)
  const btnTogglePass = document.getElementById('btn-toggle-password');
  if (btnTogglePass) {
    btnTogglePass.addEventListener('click', function () {
      const input = document.getElementById('password');
      if (input) {
        input.type = input.type === 'password' ? 'text' : 'password';
      }
    });
  }

  // Hitungan mundur (countdown timer) live saat terkena Rate Limiting Lockout
  const errorAlert = document.getElementById('login-error-alert');
  if (errorAlert && errorAlert.dataset.lockout) {
    let secondsLeft = parseInt(errorAlert.dataset.lockout, 10);
    const timerSpan = document.getElementById('countdown-timer');
    const errorMsg = document.getElementById('login-error-message');
    const submitBtn = document.getElementById('btn-submit-login');

    if (secondsLeft > 0 && timerSpan) {
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.style.background = '#9ca3af';
        submitBtn.style.borderColor = '#9ca3af';
        submitBtn.style.color = '#ffffff';
        submitBtn.style.cursor = 'not-allowed';
      }

      const timerInterval = setInterval(function () {
        secondsLeft--;
        if (secondsLeft <= 0) {
          clearInterval(timerInterval);
          timerSpan.textContent = '0 detik';
          if (errorMsg) {
            errorMsg.textContent = 'Waktu penguncian telah berakhir. Silakan coba login kembali.';
          }
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.style.background = '';
            submitBtn.style.borderColor = '';
            submitBtn.style.color = '';
            submitBtn.style.cursor = 'pointer';
          }
        } else {
          const m = Math.floor(secondsLeft / 60);
          const s = secondsLeft % 60;
          timerSpan.textContent = (m > 0 ? m + ' menit ' : '') + s + ' detik';
        }
      }, 1000);
    }
  }

  // Pencegahan double-submit pada form login
  const formLogin = document.getElementById('form-login');
  if (formLogin) {
    formLogin.addEventListener('submit', function (event) {
      if (formLogin.dataset.submitting === 'true') {
        event.preventDefault();
        return;
      }
      formLogin.dataset.submitting = 'true';
      const btn = document.getElementById('btn-submit-login');
      if (btn) {
        btn.style.background = '#9ca3af';
        btn.style.borderColor = '#9ca3af';
        btn.style.color = '#ffffff';
        btn.style.opacity = '1';
        btn.style.cursor = 'not-allowed';
        btn.textContent = 'Memproses...';
        setTimeout(function () {
          btn.disabled = true;
        }, 0);
      }
    });
  }
});

// Menahan tombol Back agar tetap berada di halaman login (tidak keluar dari web)
(function () {
  window.history.pushState(null, document.title, window.location.href);
  window.addEventListener('popstate', function () {
    window.history.pushState(null, document.title, window.location.href);
  });
})();

// Mencegah bfcache menampilkan halaman login yang tertahan saat tombol kembali ditekan
window.addEventListener('pageshow', function (event) {
  if (event.persisted || (window.performance && window.performance.navigation && window.performance.navigation.type === 2)) {
    window.location.reload();
  }
});
</script>
</body>
</html>
