<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIM-STOK TI Kampus</title>
    <link rel="stylesheet" href="{{ asset('css/campus-theme.css?v=5') }}">
</head>
<body class="auth-body">
    <!-- Animasi 3D Tepi Bertema Biru Muda & Infrastruktur TI -->
    <div class="auth-edge-fx" aria-hidden="true">
        <span class="fx-cube fx-cube-tl"></span>
        <span class="fx-cube fx-cube-bl"></span>
        <span class="fx-cube fx-cube-tr"></span>
        <span class="fx-cube fx-cube-br"></span>
        <span class="fx-ring fx-ring-left"></span>
        <span class="fx-ring fx-ring-right"></span>
        <span class="fx-dot fx-dot-1"></span>
        <span class="fx-dot fx-dot-2"></span>
        <span class="fx-dot fx-dot-3"></span>
        <span class="fx-dot fx-dot-4"></span>
        <span class="fx-dot fx-dot-5"></span>
        <span class="fx-dot fx-dot-6"></span>
    </div>
    <div class="auth-box">
        <div class="auth-top">
            <div class="auth-emblem" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
            </div>
            <h1>SIM-STOK TI Kampus</h1>
            <p>Sistem Informasi Pengadaan &amp; Stok Infrastruktur TI — Lab TKITI</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" autocomplete="off">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Username (Gmail) <span class="req">*</span></label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="contoh: admin@gmail.com" autocomplete="off" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password <span class="req">*</span></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password Anda" autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;padding:11px;">
                Masuk ke Sistem
            </button>
        </form>

        <div class="auth-switch">
            Belum memiliki akun User? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>

        <div class="demo-panel">
            <strong>Akun Demo (Laravel Bcrypt Hash):</strong><br>
            &bull; Admin: <code>admin@gmail.com</code> / <code>123456</code><br>
            &bull; User: <code>user@gmail.com</code> / <code>123456</code>
        </div>
    </div>
    <script src="{{ asset('js/ui-3d.js?v=8') }}"></script>
</body>
</html>
