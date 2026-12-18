<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun User — SIM-STOK TI Kampus</title>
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
    <div class="auth-box" style="max-width:490px;">
        <div class="auth-top">
            <div class="auth-emblem" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
            </div>
            <h1>Registrasi Akun User</h1>
            <p>Buat akun untuk melihat stok infrastruktur TI &amp; mencatat pengambilan barang</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}" autocomplete="off">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">Nama Lengkap <span class="req">*</span></label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Username / Alamat Gmail <span class="req">*</span></label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="namaanda@gmail.com" required>
                <div class="form-hint">Wajib menggunakan alamat Gmail (@gmail.com) sebagai username login.</div>
            </div>

            <div class="form-group">
                <label class="form-label" for="unit_kerja">Unit / Lab</label>
                <input type="text" id="unit_kerja" name="unit_kerja" class="form-control" value="{{ old('unit_kerja', 'Laboratorium TKITI') }}">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="password">Password <span class="req">*</span></label>
                    <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Password <span class="req">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="6" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;padding:11px;">
                Daftar Akun User
            </button>
        </form>

        <div class="auth-switch">
            Sudah punya akun? <a href="{{ route('login') }}">Kembali ke Login</a>
        </div>
    </div>
    <script src="{{ asset('js/ui-3d.js?v=8') }}"></script>
</body>
</html>
