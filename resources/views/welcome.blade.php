<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Sweet Bakery</title>
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Font Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom Style dari folder public -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom-style.css') }}">

    <style>
        :root {
            --sb-crimson: #D92648;
            --sb-crimson-dark: #b91c3a;
            --sb-bg: #F3F5F8;
            --sb-text: #1E2530;
            --sb-muted: #6C757D;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--sb-bg);
            color: var(--sb-text);
            margin: 0;
        }

        /* Navbar */
        .navbar-sb {
            background-color: #FFFFFF;
            padding: 0.95rem 0;
            box-shadow: 0 1px 10px rgba(0, 0, 0, 0.03);
        }

        .sb-logo {
            width: 36px;
            height: 36px;
            background-color: var(--sb-crimson);
            color: #FFFFFF;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.92rem;
            letter-spacing: -0.5px;
        }

        .navbar-sb .nav-link {
            color: var(--sb-text);
            font-size: 0.92rem;
            font-weight: 500;
            padding: 0.4rem 1.1rem;
            transition: color 0.2s;
        }

        .navbar-sb .nav-link:hover,
        .navbar-sb .nav-link.active {
            color: var(--sb-crimson);
            font-weight: 600;
        }

        .btn-sb {
            background-color: var(--sb-crimson);
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.55rem 1.5rem;
            transition: all 0.2s ease;
        }

        .btn-sb:hover {
            background-color: var(--sb-crimson-dark);
            color: #FFFFFF;
        }

        .user-badge {
            background-color: #FFF0F3;
            color: var(--sb-crimson);
            border: 1px solid #FAD1D8;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.45rem 0.9rem;
        }

        /* Hero Section */
        .hero-box {
            background-color: #FFFFFF;
            border-radius: 16px;
            padding: 2.75rem 3rem;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.025);
        }

        .hero-heading {
            font-size: 2.35rem;
            font-weight: 800;
            line-height: 1.22;
            color: #212529;
            margin-bottom: 1rem;
        }

        .hero-desc {
            color: var(--sb-muted);
            font-size: 0.96rem;
            line-height: 1.65;
            margin-bottom: 1.75rem;
        }

        .hero-banner {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            height: 255px;
        }

        .hero-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-banner-caption {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(18, 14, 12, 0.72) 0%, rgba(18, 14, 12, 0.12) 65%, rgba(18, 14, 12, 0.35) 100%);
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 1.4rem;
            text-align: center;
        }

        /* Menu Favorit */
        .section-heading {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--sb-text);
            margin-bottom: 1.4rem;
        }

        .menu-card {
            background-color: #FFFFFF;
            border-radius: 14px;
            padding: 1.1rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.025);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.06);
        }

        .menu-img-wrap {
            width: 100%;
            height: 185px;
            border-radius: 10px;
            overflow: hidden;
            background-color: #F8F9FA;
            margin-bottom: 1.1rem;
        }

        .menu-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menu-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--sb-text);
            margin-bottom: 0.25rem;
        }

        .menu-price {
            font-size: 0.9rem;
            color: var(--sb-muted);
            font-weight: 500;
        }

        .btn-pesan {
            background-color: var(--sb-crimson);
            color: #FFFFFF;
            border: none;
            border-radius: 7px;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.45rem 1.35rem;
        }

        .btn-pesan:hover {
            background-color: var(--sb-crimson-dark);
            color: #FFFFFF;
        }

        @media (max-width: 767.98px) {
            .hero-box {
                padding: 1.75rem;
            }
            .hero-heading {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-sb sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('beranda') }}">
                <span class="sb-logo">SB</span>
                <span>Sweet Bakery</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center me-lg-3">
                    <li class="nav-item">
                        <a class="nav-link active" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('menu') }}">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalGaleri">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalKontak">Kontak</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    <button type="button" class="btn btn-link text-dark p-1 me-1" data-bs-toggle="collapse" data-bs-target="#searchCollapse" title="Cari Menu">
                        <i class="bi bi-search fs-5"></i>
                    </button>

                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="user-badge text-decoration-none">
                                <i class="bi bi-shield-lock-fill me-1"></i> Dashboard Admin
                            </a>
                        @else
                            <span class="user-badge">
                                <i class="bi bi-person-circle me-1"></i> Pelanggan: {{ Auth::user()->name }}
                            </span>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold px-3 py-2 rounded-3">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sb">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Pencarian Cepat (Tersembunyi sampai ikon kaca pembesar diklik) -->
    <div class="collapse bg-white border-bottom" id="searchCollapse">
        <div class="container py-2">
            <input type="text" id="searchMenuInput" class="form-control form-control-sm" placeholder="Ketik nama menu (contoh: Croissant, Chocolate Cake, Paket Roti Box)...">
        </div>
    </div>

    <!-- Konten Utama -->
    <main class="container py-4 my-2" id="beranda">
        <!-- Hero Card -->
        <section class="hero-box mb-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h1 class="hero-heading">Nikmati Kehangatan Roti Premium Juara!</h1>
                    <p class="hero-desc">
                        Pesan hampers &amp; catering roti untuk acara Anda sekarang juga.<br class="d-none d-md-inline">
                        Pilihan menu lezat untuk kebutuhan harian dan acara.
                    </p>
                    <a href="{{ route('menu') }}" class="btn btn-sb">Lihat Menu</a>
                </div>
                <div class="col-lg-6">
                    <div class="hero-banner">
                        <img src="{{ asset('assets/images/banner-bakery.jpg') }}"
                             onerror="this.src='
