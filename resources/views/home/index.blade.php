@extends('layouts.app')

@section('title', 'Beranda — ' . config('app.name'))

@section('content')
<!-- Banner Promosi Utama -->
<div id="heroMarketplaceCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-inner rounded-4 shadow-sm">
        <div class="carousel-item active">
            <div class="mp-hero-card p-4 p-md-5">
                <div class="mp-hero-orb" style="width: 340px; height: 340px; top: -120px; right: -80px;"></div>
                <div class="row align-items-center g-4 position-relative">
                    <div class="col-lg-7">
                        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">
                            <i class="bi bi-stars me-1"></i>Marketplace Fisik & Digital Terpadu
                        </span>
                        <h1 class="display-6 fw-extrabold mb-3">
                            Belanja Produk Fisik &amp; Aset Digital dalam Satu Platform Modern
                        </h1>
                        <p class="opacity-75 mb-4 fs-6">
                            Didukung <strong>Smart Product Type System</strong>: pengiriman kurir otomatis untuk produk fisik serta unduhan instan bebas ongkir untuk produk digital.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('products.index') }}" class="btn btn-light fw-bold rounded-3 px-4 py-2.5 text-primary">
                                <i class="bi bi-bag-heart me-1"></i>Jelajahi Katalog
                            </a>
                            <a href="{{ route('products.index', ['type' => 'digital']) }}" class="btn btn-outline-light fw-semibold rounded-3 px-4 py-2.5">
                                <i class="bi bi-cloud-arrow-down me-1"></i>Produk Digital Instan
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-4 p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-white text-primary rounded-3 p-2 fs-4"><i class="bi bi-truck"></i></div>
                                <div>
                                    <div class="fw-bold">Physical Product</div>
                                    <small class="opacity-75">Cek stok real-time &amp; hitung ongkos kirim otomatis</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-white text-primary rounded-3 p-2 fs-4"><i class="bi bi-lightning-charge-fill"></i></div>
                                <div>
                                    <div class="fw-bold">Digital Product</div>
                                    <small class="opacity-75">Tanpa alamat, bebas ongkir, langsung unduh saat lunas</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="mp-hero-card p-4 p-md-5" style="background: linear-gradient(125deg, #1e3a8a 0%, #2563eb 52%, #7c3aed 100%);">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3 fw-bold">
                            <i class="bi bi-award-fill me-1"></i>Pilihan Mahasiswa &amp; Profesional
                        </span>
                        <h2 class="display-6 fw-extrabold mb-3">
                            Koleksi Perangkat Kerja, E-Book, UI Kit &amp; Lisensi Software
                        </h2>
                        <p class="opacity-75 mb-4">
                            Temukan produk terlaris dengan ulasan terverifikasi dari pembeli langsung di NexaMarket.
                        </p>
                        <a href="{{ route('products.index', ['sort' => 'bestseller']) }}" class="btn btn-light fw-bold rounded-3 px-4 py-2.5 text-primary">
                            <i class="bi bi-fire me-1"></i>Lihat Produk Terlaris
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroMarketplaceCarousel" data-bs-slide="prev" style="width: 5%;">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Sebelumnya</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroMarketplaceCarousel" data-bs-slide="next" style="width: 5%;">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Berikutnya</span>
    </button>
</div>

<!-- Kategori Produk -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">Kategori Pilihan</h4>
            <small class="text-muted">Pilih kategori untuk memfilter katalog marketplace</small>
        </div>
        <a href="{{ route('products.index') }}" class="text-decoration-none fw-semibold small" style="color: var(--mp-primary);">
            Semua Produk <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-3">
        @foreach ($categories as $category)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="mp-category-tile h-100">
                    <span class="mp-category-icon">
                        <i class="bi {{ $category->icon ?: 'bi-tag' }}"></i>
                    </span>
                    <div class="fw-semibold small mb-1">{{ $category->name }}</div>
                    <span class="text-muted" style="font-size: 0.72rem;">{{ $category->products_count }} produk</span>
                </a>
            </div>
        @endforeach
    </div>
</section>

<!-- Produk Rekomendasi -->
@if ($recommendedProducts->isNotEmpty())
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-stars text-primary me-2"></i>Produk Rekomendasi</h4>
            <small class="text-muted">Pilihan unggulan dengan rating dan kualitas terbaik</small>
        </div>
        <a href="{{ route('products.index') }}" class="text-decoration-none fw-semibold small" style="color: var(--mp-primary);">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-3">
        @foreach ($recommendedProducts as $product)
            <div class="col-sm-6 col-lg-3">
                @include('components.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>
@endif

<!-- Produk Terlaris -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-fire text-danger me-2"></i>Produk Terlaris</h4>
            <small class="text-muted">Paling banyak dibeli di NexaMarket</small>
        </div>
        <a href="{{ route('products.index', ['sort' => 'bestseller']) }}" class="text-decoration-none fw-semibold small" style="color: var(--mp-primary);">
            Lihat Terlaris <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-3">
        @foreach ($bestSellerProducts as $product)
            <div class="col-sm-6 col-lg-3">
                @include('components.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>

<!-- Produk Terbaru -->
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Produk Terbaru</h4>
            <small class="text-muted">Rilisan terbaru produk fisik dan digital</small>
        </div>
        <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="text-decoration-none fw-semibold small" style="color: var(--mp-primary);">
            Lihat Katalog <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-3">
        @foreach ($newestProducts as $product)
            <div class="col-sm-6 col-lg-3">
                @include('components.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>
@endsection
