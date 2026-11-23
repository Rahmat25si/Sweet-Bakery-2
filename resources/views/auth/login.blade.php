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
    </style>
</head>
<body class="p-3">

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
                <p class="small opacity-75 mb-0">
                    Masuk ke panel administrator untuk mengelola katalog roti, stok produk, dan pesanan pelanggan Sweet Bakery.
                </p>
            </div>
            <div class="small opacity-75 mt-4">
                &copy; {{ date('Y') }} Sweet Bakery Pekanbaru
            </div>
        </div>

        <!-- Panel Kanan: Form Email & Password -->
        <div class="col-md-7 bg-white p-4 p-md-5">
            <h4 class="fw-bold text-dark mb-1">Selamat Datang</h4>
            <p class="text-muted small mb-4">Silakan masukkan email dan password akun Anda.</p>

            @if($errors->any())
                <div class="alert alert-danger py-2 small rounded-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control border-start-0" placeholder="nama@email.com" required autofocus>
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

                <button type="submit" class="btn btn-crimson w-100 py-2 fw-semibold rounded-3">
                    Masuk
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
