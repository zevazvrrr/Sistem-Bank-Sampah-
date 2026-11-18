<aside class="sidebar">

    <div class="sidebar-brand">
        <div class="logo-box">
            <svg viewBox="0 0 24 24" width="20" height="20"
                 fill="none" stroke="white" stroke-width="2">
                <path d="M7 3 3 7l4 4"/>
                <path d="M3 7h11a5 5 0 0 1 5 5v1"/>
                <path d="m17 21 4-4-4-4"/>
                <path d="M21 17H10a5 5 0 0 1-5-5v-1"/>
            </svg>
        </div>

        <div class="brand-text">
            <div style="font-size: 16px; font-weight: 700; color: #065f34; line-height: 1.2;">Bank Sampah</div>
            <span style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; display: block;">
                {{ (Auth::user()?->role === 'admin' || session('role') === 'admin') ? 'PANEL PENGELOLA' : 'PORTAL NASABAH' }}
            </span>
        </div>
    </div>

    <ul class="sidebar-nav">

        {{-- Menu Khusus Admin --}}
        @if(session('role') !== 'nasabah')
        <li>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="7" height="7" x="3" y="3" rx="1"/>
                        <rect width="7" height="7" x="14" y="3" rx="1"/>
                        <rect width="7" height="7" x="14" y="14" rx="1"/>
                        <rect width="7" height="7" x="3" y="14" rx="1"/>
                    </svg>
                </span>
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('nasabah.index') }}" class="nav-link {{ request()->routeIs('nasabah.*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </span>
                Kelola Nasabah
            </a>
        </li>

        <li>
            <a href="{{ route('input_sampah') }}" class="nav-link {{ request()->routeIs('input_sampah') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1"/>
                        <circle cx="19" cy="21" r="1"/>
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                    </svg>
                </span>
                Input Sampah
            </a>
        </li>

        <li>
            <a href="{{ route('riwayat_transaksi') }}" class="nav-link {{ request()->routeIs('riwayat_transaksi') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </span>
                Riwayat Transaksi
            </a>
        </li>
        @endif

        {{-- Menu Saldo Tabungan: KHUSUS ROLE NASABAH (Di Admin Tetap Tidak Ada) --}}
        @if(session('role') === 'nasabah')
        <li>
            <a href="{{ route('saldo_tabungan') }}" class="nav-link {{ request()->routeIs('saldo_tabungan') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="14" x="2" y="5" rx="2"/>
                        <line x1="2" x2="22" y1="10" y2="10"/>
                    </svg>
                </span>
                Saldo Tabungan
            </a>
        </li>
        @endif

        {{-- Lanjutan Menu Khusus Admin --}}
        @if(session('role') !== 'nasabah')
        <li>
            <a href="{{ route('laporan') }}" class="nav-link {{ request()->routeIs('laporan') || request()->is('laporan*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                    </svg>
                </span>
                Laporan
            </a>
        </li>

        <li>
            <a href="{{ route('jenis_sampah') }}" class="nav-link {{ request()->routeIs('jenis_sampah') || request()->is('jenis-sampah*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/>
                        <path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/>
                        <path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>
                    </svg>
                </span>
                Kelola Jenis Sampah
            </a>
        </li>
        @endif

    </ul>

    <div class="sidebar-footer">
        <ul>
            @if(session('role') !== 'nasabah')
            <li>
                <a href="#" class="nav-link">
                    <span class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="3"/>
                            <path d="M19.4 13a7.7 7.7 0 0 0 0-2l2-1.6-2-3.4-2.4 1a7.6 7.6 0 0 0-1.7-1L15 3h-6l-.3 2.6a7.6 7.6 0 0 0-1.7 1l-2.4-1-2 3.4L4.6 11a7.7 7.7 0 0 0 0 2l-2 1.6 2 3.4 2.4-1a7.6 7.6 0 0 0 1.7 1L9 21h6l.3-2.6a7.6 7.6 0 0 0 1.7-1l2.4 1 2-3.4-2-1.6Z"/>
                        </svg>
                    </span>
                    Settings
                </a>
            </li>
            @endif

            <li>
                <a href="{{ route('logout') }}" class="nav-link logout">
                    <span class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <path d="m16 17 5-5-5-5"/>
                            <path d="M21 12H9"/>
                        </svg>
                    </span>
                    Logout
                </a>
            </li>

        </ul>
    </div>

</aside>
