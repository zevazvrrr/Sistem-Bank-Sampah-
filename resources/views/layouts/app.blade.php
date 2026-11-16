<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Bank Sampah')</title>
    <style>
        :root {
            --primary: #065f34;
            --primary-hover: #054a29;
            --primary-light: #e8f5e9;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --bg-body: #f3f4f6;
            --bg-card: #ffffff;
            --border-color: #e5e7eb;
            --danger: #dc2626;
            --success: #16a34a;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        aside.sidebar {
            width: 260px;
            background: #ffffff;
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
        }

        .sidebar-brand-text h2 {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.2;
        }

        .sidebar-brand-text span {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            padding: 20px 12px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .menu-title {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--text-muted);
            padding: 0 12px 10px;
            letter-spacing: 0.5px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            color: var(--text-main);
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
            transition: all 0.2s ease;
        }

        .menu-item:hover {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        .menu-item.active {
            background-color: var(--primary);
            color: #ffffff;
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--border-color);
            background: #fafafa;
        }

        .user-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .user-name {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-main);
        }

        .user-badge {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-admin { background: #fee2e2; color: #991b1b; }
        .badge-nasabah { background: #dcfce7; color: #166534; }

        .btn-logout {
            width: 100%;
            padding: 9px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            color: var(--danger);
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: #fee2e2;
            border-color: #fca5a5;
        }

        /* Main Content */
        main.main-content {
            margin-left: 260px;
            flex-grow: 1;
            padding: 32px;
            max-width: 1300px;
        }

        .page-header {
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }

        /* Flash Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Cards & Tables */
        .card {
            background: var(--bg-card);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }

        .card-title {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 16px;
            color: var(--text-main);
        }

        table.custom-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        table.custom-table th, table.custom-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        table.custom-table th {
            background-color: #f9fafb;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        table.custom-table tr:hover td {
            background-color: #f9fafb;
        }

        /* Buttons & Forms */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.15s ease;
        }

        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-secondary { background: #e5e7eb; color: var(--text-main); }
        .btn-secondary:hover { background: #d1d5db; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 5px 10px; font-size: 12.5px; }

        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--text-main);
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 14px;
            background: #fff;
            outline: none;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(6, 95, 52, 0.15);
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar Dinamis Sesuai Role -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-logo">🌱</div>
            <div class="sidebar-brand-text">
                <h2>Bank Sampah</h2>
                <span>{{ Auth::user()->role === 'admin' ? 'Panel Pengelola' : 'Portal Nasabah' }}</span>
            </div>
        </div>

        <nav class="sidebar-menu">
            @if(Auth::user()->role === 'admin')
                <div class="menu-title">Menu Utama Admin</div>
                <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span>📊</span> Dashboard
                </a>
                <a href="{{ route('admin.input-sampah.index') }}" class="menu-item {{ request()->routeIs('admin.input-sampah.*') ? 'active' : '' }}">
                    <span>📥</span> Input Sampah
                </a>
                <a href="{{ route('admin.jenis-sampah.index') }}" class="menu-item {{ request()->routeIs('admin.jenis-sampah.*') ? 'active' : '' }}">
                    <span>♻️</span> Kelola Jenis Sampah
                </a>
                <a href="{{ route('admin.nasabah.index') }}" class="menu-item {{ request()->routeIs('admin.nasabah.*') ? 'active' : '' }}">
                    <span>👥</span> Kelola Nasabah
                </a>
                <a href="{{ route('admin.riwayat.index') }}" class="menu-item {{ request()->routeIs('admin.riwayat.*') ? 'active' : '' }}">
                    <span>📜</span> Riwayat Transaksi
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <span>📄</span> Cetak Laporan
                </a>
            @else
                <div class="menu-title">Menu Nasabah</div>
                <a href="{{ route('nasabah.saldo') }}" class="menu-item {{ request()->routeIs('nasabah.saldo') ? 'active' : '' }}">
                    <span>💰</span> Saldo Tabungan
                </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                </div>
                <span class="user-badge {{ Auth::user()->role === 'admin' ? 'badge-admin' : 'badge-nasabah' }}">
                    {{ Auth::user()->role }}
                </span>
            </div>
            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                @csrf
                <button type="submit" class="btn-logout">Keluar (Logout)</button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="padding-left: 20px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @yield('scripts')

    <script>
        // ========================================================
        // LOGIKA RIWAYAT NAVIGASI & TOMBOL BACK
        // ========================================================
        (function () {
            const isDashboard = {{ (request()->routeIs('admin.dashboard') || request()->routeIs('nasabah.saldo')) ? 'true' : 'false' }};
            const currentUrl = window.location.href;

            // Catat alur perpindahan halaman di sessionStorage
            try {
                let navHistory = JSON.parse(sessionStorage.getItem('app_nav_history') || '[]');
                if (!Array.isArray(navHistory)) navHistory = [];

                if (isDashboard) {
                    // Ketika tiba di Dashboard (halaman utama), set atau reset sebagai halaman awal navigasi
                    if (navHistory.length === 0 || !navHistory.includes(currentUrl)) {
                        navHistory = [currentUrl];
                    }
                } else {
                    // Catat ke riwayat navigasi jika URL berbeda dari halaman terakhir
                    if (navHistory.length === 0 || navHistory[navHistory.length - 1] !== currentUrl) {
                        navHistory.push(currentUrl);
                        if (navHistory.length > 50) navHistory.shift();
                    }
                }
                sessionStorage.setItem('app_nav_history', JSON.stringify(navHistory));
            } catch (e) {
                // Abaikan jika browser membatasi sessionStorage
            }

            // HANYA jika berada di halaman Dashboard (halaman pangkal):
            // Ketika pengguna menekan tombol Back dari Dashboard untuk keluar,
            // langsung arahkan ke rute logout agar sesi dihapus dan kembali ke halaman Login (bukan keluar web).
            if (isDashboard) {
                window.history.pushState(null, document.title, window.location.href);

                window.addEventListener('popstate', function (event) {
                    window.location.replace("{{ route('logout') }}");
                });
            }
            // Di halaman selain Dashboard (Input Sampah, Jenis Sampah, Cetak Laporan, dll):
            // Navigasi tombol Back browser berjalan normal secara berurutan sesuai riwayat kunjungan.
        })();

        // Mencegah masalah pemulihan bfcache yang tidak konsisten
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                // Halaman dipulihkan dari cache browser
            }
        });
    </script>
</body>
</html>
