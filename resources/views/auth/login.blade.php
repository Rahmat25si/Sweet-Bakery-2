<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sweet Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #F8F9FA;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            max-width: 880px;
            width: 100%;
            border-radius: 20px;
            overflow: hidden;
        }
        .brand-panel {
            background: linear-gradient(145deg, #D92648, #A61733);
            color: #fff;
        }
        .btn-crimson {
            background-color: #D92648;
            color: #fff;
            border: none;
        }
        .btn-crimson:hover {
            background-color: #B81D3B;
            color: #fff;
        }
        .role-switcher {
            background-color: #F1F3F5;
            padding: 5px;
            border-radius: 12px;
            display: flex;
            gap: 6px;
        }
        .role-btn {
            flex: 1;
            border: none;
            background: transparent;
            padding: 9px 12px;
            border-radius: 9px;
            font-size: 0.875rem;
            font-weight: 600;
            color: #6C757D;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .role-btn.active {
            background-color: #fff;
            color: #D92648;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body class="p-3">

@php
    $selectedRole = old('login_as', 'pelanggan');
@endphp

<div class="card border-0 shadow-lg login-card">
    <div class="row g-0">
        <!-- Panel Kiri: Branding Sweet Bakery -->
        <div class="col-md-5 brand-panel p-5 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-2 mb-4">
                    <span class="badge bg-white text-danger fw-bold fs-6 px-2 py-2 rounded-3">SB</span>
                    <span class="fw-bold fs-5">Sweet Bakery</span>
                </div>
                <h3 class="fw-bold mb-3">Fresh Bread Everyday</h3>
                <p id="panelDescription" class="small opacity-75 mb-0">
                    {{ $selectedRole === 'admin'
                        ? 'Masuk ke panel administrator untuk mengelola katalog roti, stok produk, dan pesanan pelanggan Sweet Bakery.'
                        : 'Masuk sebagai pelanggan untuk menjelajahi katalog roti segar dan memesan roti favorit Anda di Sweet Bakery.' }}
                </p>
            </div>
            <div class="small opacity-75 mt-4">
                &copy; {{ date('Y') }} Sweet Bakery Pekanbaru
            </div>
        </div>

        <!-- Panel Kanan: Form Email & Password -->
        <div class="col-md-7 bg-white p-4 p-md-5">
            <h4 class="fw-bold text-dark mb-1">Selamat Datang</h4>
            <p id="formSubtitle" class="text-muted small mb-3">
                {{ $selectedRole === 'admin'
                    ? 'Silakan masuk menggunakan akun Administrator.'
                    : 'Silakan masuk menggunakan akun Pelanggan Anda.' }}
            </p>

            <!-- 2 Opsi Role Login -->
            <div class="role-switcher mb-4">
                <button type="button" id="btnPelanggan" class="role-btn {{ $selectedRole === 'pelanggan' ? 'active' : '' }}" onclick="setLoginRole('pelanggan')">
                    <i class="bi bi-person me-1"></i> Login Pelanggan
                </button>
                <button type="button" id="btnAdmin" class="role-btn {{ $selectedRole === 'admin' ? 'active' : '' }}" onclick="setLoginRole('admin')">
                    <i class="bi bi-shield-lock me-1"></i> Login Admin
                </button>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 small rounded-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <input type="hidden" name="login_as" id="loginAsInput" value="{{ $selectedRole }}">

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control border-start-0" placeholder="{{ $selectedRole === 'admin' ? 'admin@sweetbakery.com' : 'pelanggan@sweetbakery.com' }}" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" id="password" name="password" class="form-control border-start-0" placeholder="Masukkan password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ url('/') }}" class="small text-decoration-none" style="color: #D92648;">
                        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>

                <button type="submit" id="submitBtn" class="btn btn-crimson w-100 py-2 fw-semibold rounded-3">
                    {{ $selectedRole === 'admin' ? 'Masuk sebagai Admin' : 'Masuk sebagai Pelanggan' }}
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function setLoginRole(role) {
        document.getElementById('loginAsInput').value = role;

        const btnPelanggan = document.getElementById('btnPelanggan');
        const btnAdmin = document.getElementById('btnAdmin');
        const panelDescription = document.getElementById('panelDescription');
        const formSubtitle = document.getElementById('formSubtitle');
        const submitBtn = document.getElementById('submitBtn');
        const emailInput = document.getElementById('email');

        if (role === 'admin') {
            btnAdmin.classList.add('active');
            btnPelanggan.classList.remove('active');
            panelDescription.textContent = 'Masuk ke panel administrator untuk mengelola katalog roti, stok produk, dan pesanan pelanggan Sweet Bakery.';
            formSubtitle.textContent = 'Silakan masuk menggunakan akun Administrator.';
            submitBtn.textContent = 'Masuk sebagai Admin';
            emailInput.placeholder = 'admin@sweetbakery.com';
        } else {
            btnPelanggan.classList.add('active');
            btnAdmin.classList.remove('active');
            panelDescription.textContent = 'Masuk sebagai pelanggan untuk menjelajahi katalog roti segar dan memesan roti favorit Anda di Sweet Bakery.';
            formSubtitle.textContent = 'Silakan masuk menggunakan akun Pelanggan Anda.';
            submitBtn.textContent = 'Masuk sebagai Pelanggan';
            emailInput.placeholder = 'pelanggan@sweetbakery.com';
        }
    }
</script>
</body>
</html>
