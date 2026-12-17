<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Bank Sampah')</title>
    <style nonce="{{ Vite::cspNonce() }}">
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
            overflow: hidden;
            max-height: 200px;
            transition: opacity 0.4s ease, transform 0.4s ease, max-height 0.4s ease, margin-bottom 0.4s ease, padding 0.4s ease, border-width 0.4s ease;
        }

        .alert.is-hiding {
            opacity: 0;
            transform: translateY(-6px);
            max-height: 0;
            margin-bottom: 0;
            padding-top: 0;
            padding-bottom: 0;
            border-width: 0;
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

        /* Custom Pagination */
        .bs-pagination-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 12px;
        }
        .bs-pagination-info {
            font-size: 13px;
            color: var(--text-muted);
        }
        .bs-pagination {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .bs-page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 11px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            background: #fff;
            color: var(--text-main);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        a.bs-page-link:hover {
            background: #f3f4f6;
            border-color: #d1d5db;
            color: var(--primary);
        }
        .bs-pagination li.active .bs-page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            font-weight: 600;
        }
        .bs-pagination li.disabled .bs-page-link {
            background: #f9fafb;
            color: #9ca3af;
            cursor: not-allowed;
        }
    </style>
    @yield('styles')
</head>
<body>

    {{-- Sidebar Dinamis Sesuai Role --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-logo" style="background: #0d7a41; border-radius: 8px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="white" stroke-width="2">
                    <path d="M7 3 3 7l4 4"/>
                    <path d="M3 7h11a5 5 0 0 1 5 5v1"/>
                    <path d="m17 21 4-4-4-4"/>
                    <path d="M21 17H10a5 5 0 0 1-5-5v-1"/>
                </svg>
            </div>
            <div class="sidebar-brand-text">
                <h2>Bank Sampah</h2>
                <span>{{ (Auth::user()?->role === 'admin' || session('role') === 'admin') ? 'PANEL PENGELOLA' : 'PORTAL NASABAH' }}</span>
            </div>
        </div>

        <nav class="sidebar-menu">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="7" height="7" x="3" y="3" rx="1"/>
                        <rect width="7" height="7" x="14" y="3" rx="1"/>
                        <rect width="7" height="7" x="14" y="14" rx="1"/>
                        <rect width="7" height="7" x="3" y="14" rx="1"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.nasabah.index') }}" class="menu-item {{ request()->routeIs('admin.nasabah.*') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span>Kelola Nasabah</span>
                </a>

                <a href="{{ route('admin.input-sampah.index') }}" class="menu-item {{ request()->routeIs('admin.input-sampah.*') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1"/>
                        <circle cx="19" cy="21" r="1"/>
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                    </svg>
                    <span>Input Sampah</span>
                </a>

                <a href="{{ route('admin.riwayat.index') }}" class="menu-item {{ request()->routeIs('admin.riwayat.*') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span>Riwayat Transaksi</span>
                </a>

                <a href="{{ route('admin.laporan.index') }}" class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                    </svg>
                    <span>Laporan</span>
                </a>

                <a href="{{ route('admin.jenis-sampah.index') }}" class="menu-item {{ request()->routeIs('admin.jenis-sampah.*') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/>
                        <path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/>
                        <path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>
                    </svg>
                    <span>Kelola Jenis Sampah</span>
                </a>
            @else
                <a href="{{ route('nasabah.saldo') }}" class="menu-item {{ request()->routeIs('nasabah.saldo') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="14" x="2" y="5" rx="2"/>
                        <line x1="2" x2="22" y1="10" y2="10"/>
                    </svg>
                    <span>Saldo Tabungan</span>
                </a>

                <a href="{{ route('nasabah.penarikan.index') }}" class="menu-item {{ request()->routeIs('nasabah.penarikan.*') ? 'active' : '' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                    <span>Penarikan Saldo</span>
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

    {{-- Konten Utama --}}
    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success" data-auto-dismiss="5000" role="status">{{ session('success') }}</div>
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

    <script nonce="{{ Vite::cspNonce() }}">
        (function () {
            document.querySelectorAll('.alert[data-auto-dismiss]').forEach(function (alertEl) {
                const delay = parseInt(alertEl.dataset.autoDismiss, 10) || 5000;

                window.setTimeout(function () {
                    alertEl.classList.add('is-hiding');
                    window.setTimeout(function () {
                        alertEl.remove();
                    }, 450);
                }, delay);
            });

            const isDashboard = {{ (request()->routeIs('admin.dashboard') || request()->routeIs('nasabah.saldo')) ? 'true' : 'false' }};

            if (isDashboard) {
                window.history.pushState(null, document.title, window.location.href);

                window.addEventListener('popstate', function () {
                    window.location.replace("{{ route('logout') }}");
                });
            }

            // Pencegahan global double-submit pada seluruh form POST/PUT/PATCH/DELETE
            document.addEventListener('submit', function (event) {
                const form = event.target;
                if (!form || form.tagName !== 'FORM') return;

                const method = (form.getAttribute('method') || 'GET').toUpperCase();
                if (method === 'GET') return;

                // Jika submit dibatalkan (misal user klik Batal pada dialog confirm hapus), jangan kunci tombol
                if (event.defaultPrevented) return;

                if (form.dataset.submitting === 'true') {
                    event.preventDefault();
                    return;
                }

                form.dataset.submitting = 'true';

                const buttons = form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])');
                buttons.forEach(function (btn) {
                    btn.dataset.originalHtml = btn.innerHTML;
                    btn.dataset.originalStyle = btn.getAttribute('style') || '';
                    btn.style.backgroundColor = '#9ca3af';
                    btn.style.borderColor = '#9ca3af';
                    btn.style.color = '#ffffff';
                    btn.style.opacity = '1';
                    btn.style.cursor = 'not-allowed';
                    if (btn.tagName === 'BUTTON') {
                        btn.textContent = 'Memproses...';
                    } else if (btn.tagName === 'INPUT') {
                        btn.dataset.originalValue = btn.value;
                        btn.value = 'Memproses...';
                    }
                    setTimeout(function () {
                        btn.disabled = true;
                    }, 0);
                });
            });

            // Pulihkan status tombol jika halaman dikembalikan dari bfcache browser
            window.addEventListener('pageshow', function (event) {
                if (event.persisted) {
                    document.querySelectorAll('form[data-submitting="true"]').forEach(function (form) {
                        delete form.dataset.submitting;
                        form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])').forEach(function (btn) {
                            btn.disabled = false;
                            btn.setAttribute('style', btn.dataset.originalStyle || '');
                            if (btn.dataset.originalHtml) {
                                btn.innerHTML = btn.dataset.originalHtml;
                            }
                            if (btn.tagName === 'INPUT' && btn.dataset.originalValue) {
                                btn.value = btn.dataset.originalValue;
                            }
                        });
                    });
                }
            });
        })();
    </script>
</body>
</html>
