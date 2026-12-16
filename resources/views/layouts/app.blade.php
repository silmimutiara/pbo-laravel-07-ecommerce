<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'E-Commerce Marketplace'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/marketplace.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg mp-navbar sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <span class="mp-brand-badge"><i class="bi bi-bag-check-fill"></i></span>
                <span class="mp-text-gradient">NexaMarket</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-lg-3 mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('home') ? 'text-primary fw-semibold' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('products.*') ? 'text-primary fw-semibold' : '' }}" href="{{ route('products.index') }}">
                            <i class="bi bi-grid me-1"></i>Katalog
                        </a>
                    </li>
                </ul>

                <!-- Kolom Pencarian Cepat di Navbar -->
                <form action="{{ route('products.index') }}" method="GET" class="d-flex flex-grow-1 my-2 my-lg-0 me-lg-3 position-relative" role="search">
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control mp-search-input bg-light border" placeholder="Cari produk fisik, e-book, template, atau toko...">
                    <button type="submit" class="btn position-absolute end-0 top-50 translate-middle-y me-1 text-primary border-0" aria-label="Cari Produk">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        @if (! auth()->user()->isAdmin())
                            <a href="{{ route('user.dashboard') }}" class="btn btn-light border rounded-pill px-3 py-1.5 d-flex align-items-center gap-2 position-relative" title="Item di Keranjang">
                                <i class="bi bi-cart3 text-primary fs-6"></i>
                                <span class="badge rounded-pill mp-gradient-bg">{{ $navbarCartCount ?? 0 }}</span>
                            </a>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-light border rounded-pill px-3 py-1 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                @if (auth()->user()->avatar)
                                    <img src="{{ asset(auth()->user()->avatar) }}" alt="Avatar" class="mp-avatar" style="width: 28px; height: 28px;">
                                @else
                                    <span class="mp-avatar-placeholder" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                @endif
                                <span class="fw-semibold small text-dark d-none d-xl-inline">{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2 mt-2">
                                <li class="px-3 py-1 small text-muted">
                                    Masuk sebagai <strong>{{ strtoupper(auth()->user()->role) }}</strong>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item rounded-3 py-2" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}">
                                        <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded-3 py-2" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person-gear me-2 text-primary"></i>Profil & Password
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-3 py-2 text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-mp-outline px-3 py-2 btn-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-mp-primary px-3 py-2 btn-sm">
                            <i class="bi bi-person-plus me-1"></i>Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="bg-white border-top py-5 mt-5">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="mp-brand-badge"><i class="bi bi-bag-check-fill"></i></span>
                        <span class="fw-bold fs-5 mp-text-gradient">NexaMarket</span>
                    </div>
                    <p class="text-muted small mb-0">
                        Marketplace modern dengan Smart Product Type System untuk produk fisik dan produk digital instan.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="fw-semibold small mb-2">Jelajahi Marketplace</div>
                    <div class="d-flex flex-wrap gap-3 small">
                        <a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a>
                        <a href="{{ route('products.index') }}" class="text-decoration-none text-muted">Semua Produk</a>
                        <a href="{{ route('products.index', ['type' => 'physical']) }}" class="text-decoration-none text-muted">Produk Fisik</a>
                        <a href="{{ route('products.index', ['type' => 'digital']) }}" class="text-decoration-none text-muted">Produk Digital</a>
                    </div>
                </div>
                <div class="col-md-3 text-md-end text-muted small">
                    <div class="fw-semibold text-dark">Tugas Besar PBO &times; Laravel</div>
                    <div>Project 07 &bull; Silmi Mutiara Nabila</div>
                    <div>NPM 2025606601007 &bull; Kelas A</div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
