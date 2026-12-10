<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - Bank Sampah</title>
  <link rel="stylesheet" href="{{ asset('login.css') }}">
  <style nonce="{{ Vite::cspNonce() }}">
    .btn-buat-akun {
      width: 100%;
      padding: 15px;
      background: #065f34;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      cursor: pointer;
      margin-top: 4px;
    }
    .btn-buat-akun:hover { background: #054a29; }
  </style>
</head>
<body>

  <div class="login-card">

    {{-- Logo --}}
    <div class="login-logo">
      <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="white" stroke-width="2">
        <path d="M7 3 3 7l4 4"/><path d="M3 7h11a5 5 0 0 1 5 5v1"/>
        <path d="m17 21 4-4-4-4"/><path d="M21 17H10a5 5 0 0 1-5-5v-1"/>
      </svg>
    </div>

    <h1 class="login-title">Buat Akun Nasabah</h1>
    <p class="login-subtitle">Buat username dan password untuk masuk ke Bank Sampah.</p>

    {{-- Pesan error validasi --}}
    @if ($errors->any())
      <div class="alert-error">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/>
        </svg>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    {{-- Pesan sukses --}}
    @if (session('success'))
      <div style="background:#d1fae5;color:#065f34;border-radius:6px;padding:14px 18px;font-size:14.5px;font-weight:600;margin-bottom:22px;">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST" autocomplete="off">
      @csrf

      {{-- Username --}}
      <div class="form-group">
        <label for="username">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
          </svg>
          Username
        </label>
        <input
          type="text"
          id="username"
          name="username"
          placeholder="Pilih username"
          value="{{ old('username') }}"
          autocomplete="off"
          required
        >
      </div>

      {{-- Password --}}
      <div class="form-group">
        <label for="password">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>
          </svg>
          Password
        </label>
        <div class="input-wrap">
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Minimal 8 karakter"
            autocomplete="new-password"
            required
          >
          <button type="button" class="toggle-pass" data-target="password" aria-label="Lihat Password">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M1.5 12S5 5 12 5s10.5 7 10.5 7-3.5 7-10.5 7S1.5 12 1.5 12Z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
      </div>

      {{-- Konfirmasi Password --}}
      <div class="form-group">
        <label for="password_confirmation">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>
          </svg>
          Konfirmasi Password
        </label>
        <div class="input-wrap">
          <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Ulangi password"
            autocomplete="new-password"
            required
          >
          <button type="button" class="toggle-pass" data-target="password_confirmation" aria-label="Lihat Konfirmasi Password">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M1.5 12S5 5 12 5s10.5 7 10.5 7-3.5 7-10.5 7S1.5 12 1.5 12Z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
      </div>

      {{-- Tombol Daftar --}}
      <button type="submit" class="btn-buat-akun">
        Buat Akun
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="white" stroke-width="2">
          <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
        </svg>
      </button>
    </form>

    <hr class="divider">

    <p class="signup-text">Sudah memiliki akun?</p>
    <a href="{{ route('login') }}" class="btn-register">Masuk ke Sistem</a>

  </div>

  <p class="footer-copy">&copy; 2026 Bank Sampah System</p>

  <script nonce="{{ Vite::cspNonce() }}">
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.toggle-pass[data-target]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const input = document.getElementById(btn.getAttribute('data-target'));
          if (input) {
            input.type = input.type === 'password' ? 'text' : 'password';
          }
        });
      });

      // Pencegahan double-submit pada form registrasi
      const formRegister = document.querySelector('form[method="POST"]');
      if (formRegister) {
        formRegister.addEventListener('submit', function (event) {
          if (formRegister.dataset.submitting === 'true') {
            event.preventDefault();
            return;
          }
          formRegister.dataset.submitting = 'true';
          const btn = formRegister.querySelector('button[type="submit"]');
          if (btn) {
            btn.style.backgroundColor = '#9ca3af';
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

    // Mencegah cache browser menahan formulir saat tombol kembali ditekan
    window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
        window.location.reload();
      }
    });
  </script>
</body>
</html>
