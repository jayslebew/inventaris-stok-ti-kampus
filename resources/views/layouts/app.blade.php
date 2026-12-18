<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SIM-STOK TI Kampus</title>
    <link rel="stylesheet" href="{{ asset('css/campus-theme.css?v=7') }}">
</head>
<body>
<div class="page-shell">
    <header class="top-navbar {{ auth()->user()->isAdmin() ? '' : 'user-navbar' }}" id="topNavbar">
        <div class="navbar-inner">
            <a href="{{ route('dashboard') }}" class="nav-brand">
                <div class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                </div>
                <div class="brand-title">
                    <strong>SIM-STOK TI</strong>
                    <span>{{ auth()->user()->isAdmin() ? 'Panel Admin Pengadaan TI' : 'Portal Pengguna Lab TKITI' }}</span>
                </div>
            </a>

            <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('suppliers.index') }}" class="nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                        Supplier TI
                    </a>
                    <a href="{{ route('items.index') }}" class="nav-item {{ request()->routeIs('items.*') ? 'active' : '' }}">
                        Barang &amp; Stok
                    </a>
                    <a href="{{ route('transactions.index') }}" class="nav-item {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                        Laporan Transaksi
                    </a>
                @endif
            </nav>

            <div class="nav-right">
                <div class="user-pill">
                    <div class="user-circle">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="user-info">
                        <div class="uname">{{ auth()->user()->name }}</div>
                        <div class="urole">{{ auth()->user()->role }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-nav-logout">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="page-container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if (session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif
        @if (session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="site-footer-inner">
            <span>&copy; {{ date('Y') }} SIM-STOK TI Kampus — Tugas Besar Peserta Magang Laboratorium TKITI</span>
            <span>Laravel 12 + MySQL | Dev: VS Code &amp; Laragon | Deploy: Proxmox VM</span>
        </div>
    </footer>
</div>

<script src="{{ asset('js/ui-3d.js?v=8') }}"></script>
</body>
</html>
