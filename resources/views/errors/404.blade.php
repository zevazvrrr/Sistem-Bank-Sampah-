<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <style nonce="{{ Vite::cspNonce() }}">
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        body { background: #f3f4f6; color: #1f2937; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .error-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 40px 32px; max-width: 440px; width: 100%; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .error-code { font-size: 56px; font-weight: 800; color: #065f34; line-height: 1; margin-bottom: 12px; }
        .error-title { font-size: 20px; font-weight: 700; margin-bottom: 10px; }
        .error-desc { font-size: 14px; color: #6b7280; line-height: 1.6; margin-bottom: 24px; }
        .btn-back { display: inline-block; background: #065f34; color: #fff; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; }
        .btn-back:hover { background: #054a29; }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-code">404</div>
        <h1 class="error-title">Halaman Tidak Ditemukan</h1>
        <p class="error-desc">Maaf, halaman atau endpoint yang Anda tuju tidak tersedia atau telah dipindahkan.</p>
        <a href="{{ url('/') }}" class="btn-back">Kembali ke Beranda</a>
    </div>
</body>
</html>
