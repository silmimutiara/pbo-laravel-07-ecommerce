@extends('layouts.app')

@section('title', $product->name . ' — ' . config('app.name'))

@section('content')
@php
    $isDigital = $domainProduct->getType() === 'digital';
    $avgRating = $product->reviews_avg_rating ? number_format((float) $product->reviews_avg_rating, 1) : 'Belum ada rating';
@endphp

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Katalog</a></li>
        @if ($product->category)
            <li class="breadcrumb-item">
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="text-decoration-none">
                    {{ $product->category->name }}
                </a>
            </li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
    </ol>
</nav>

<div class="row g-4 mb-5">
    <!-- Gambar / Visual Produk -->
    <div class="col-lg-5">
        <div class="mp-card overflow-hidden">
            <div class="mp-product-thumb {{ $isDigital ? 'mp-thumb-digital' : 'mp-thumb-physical' }}" style="height: 360px;">
                @if ($product->image && file_exists(public_path($product->image)))
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                @else
                    <div class="text-center p-4">
                        <i class="bi {{ $isDigital ? 'bi-cloud-arrow-down-fill' : 'bi-box-seam-fill' }} display-1 d-block mb-2 opacity-75"></i>
                        <div class="fw-bold">{{ $product->category?->name }}</div>
                        <small class="opacity-75">SKU: {{ $product->sku }}</small>
                    </div>
                @endif

                <span class="mp-type-badge {{ $isDigital ? 'bg-primary text-white' : 'bg-white text-primary shadow-sm' }}">
                    <i class="bi {{ $isDigital ? 'bi-lightning-charge-fill' : 'bi-truck' }} me-1"></i>
                    {{ $fulfillmentLabel }}
                </span>
            </div>
        </div>
    </div>

    <!-- Informasi Utama Produk & Keranjang -->
    <div class="col-lg-7">
        <div class="mp-card p-4 h-100 d-flex flex-column">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge mp-gradient-soft text-primary rounded-pill px-3 py-1">
                    {{ $product->category?->name ?? 'Umum' }}
                </span>
                <span class="badge bg-light text-muted border rounded-pill px-3 py-1">
                    SKU: {{ $product->sku }}
                </span>
            </div>

            <h2 class="fw-bold mb-2">{{ $product->name }}</h2>

            <div class="d-flex flex-wrap align-items-center gap-3 text-muted small mb-3">
                <span>
                    <i class="bi bi-star-fill mp-star me-1"></i>
                    <strong class="text-dark">{{ $avgRating }}</strong>
                    ({{ $product->reviews_count }} ulasan)
                </span>
                <span>&bull;</span>
                <span>Terjual <strong class="text-dark">{{ $product->sold_count }}</strong></span>
                <span>&bull;</span>
                @if (! $isDigital)
                    <span>Stok: <strong class="{{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">{{ $product->stock }} unit</strong></span>
                @else
                    <span class="text-primary fw-semibold"><i class="bi bi-infinity me-1"></i>Stok Digital Tersedia</span>
                @endif
            </div>

            <div class="display-6 fw-extrabold mb-3" style="color: var(--mp-primary);">
                {{ $domainProduct->getFormattedPrice() }}
            </div>

            <!-- Smart Product Type Info Box -->
            <div class="mp-gradient-soft rounded-4 p-3 border mb-4">
                <div class="fw-bold small mb-1 text-primary">
                    <i class="bi bi-cpu me-1"></i>Smart Product Type System — {{ $fulfillmentLabel }}
                </div>
                @if ($domainProduct->requiresShipping())
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Memerlukan alamat pengiriman saat checkout.</li>
                        <li>Berat produk: <strong>{{ $domainProduct->getWeightGrams() }} gram</strong> (estimasi ongkir 1 unit: <strong>{{ \App\Helpers\CurrencyHelper::formatRupiah($estimatedShippingOneUnit) }}</strong>).</li>
                        <li>Mendukung metode Transfer Bank, E-Wallet, dan COD.</li>
                    </ul>
                @else
                    <ul class="small text-muted mb-0 ps-3">
                        <li>Tidak memerlukan alamat pengiriman &amp; <strong>bebas ongkos kirim (Rp 0)</strong>.</li>
                        <li>File digital: <strong>{{ $product->digital_file_name ?: 'Siap diunduh' }}</strong>.</li>
                        <li>Tersedia otomatis untuk diunduh setelah pembayaran berstatus <strong>Paid</strong>.</li>
                    </ul>
                @endif
            </div>

            <div class="mb-4">
                <h6 class="fw-bold mb-2">Deskripsi Produk</h6>
                <p class="text-muted mb-0" style="line-height: 1.7;">{{ $product->description }}</p>
            </div>

            <!-- Tombol Tambah ke Keranjang -->
            <div class="mt-auto pt-3 border-top">
                @if (auth()->check() && auth()->user()->isAdmin())
                    <div class="alert alert-info rounded-3 mb-0 small">
                        <i class="bi bi-info-circle me-1"></i>Anda sedang login sebagai Admin. Masuk sebagai akun Pembeli untuk menambahkan produk ke keranjang.
                    </div>
                @else
                    <form method="POST" action="{{ route('cart.add') }}" class="row g-2 align-items-center">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="col-auto">
                            <label for="quantity" class="visually-hidden">Jumlah</label>
                            <div class="input-group" style="width: 130px;">
                                <span class="input-group-text bg-light small">Qty</span>
                                <input type="number" id="quantity" name="quantity" value="1" min="1"
                                       max="{{ $isDigital ? 99 : max(1, $product->stock) }}"
                                       class="form-control text-center fw-semibold">
                            </div>
                        </div>

                        <div class="col">
                            <button type="submit" class="btn btn-mp-primary w-100 py-2.5"
                                    {{ (! $isDigital && $product->stock < 1) ? 'disabled' : '' }}>
                                <i class="bi bi-cart-plus-fill me-2"></i>
                                {{ (! $isDigital && $product->stock < 1) ? 'Stok Habis' : 'Tambah ke Keranjang' }}
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <!-- Informasi Penjual -->
    <div class="col-lg-4">
        <div class="mp-card p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-shop-window me-2 text-primary"></i>Informasi Penjual</h6>
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="mp-avatar-placeholder" style="width: 52px; height: 52px; font-size: 1.2rem;">
                    {{ strtoupper(substr($product->seller_name, 0, 1)) }}
                </div>
                <div>
                    <div class="fw-bold">{{ $product->seller_name }}</div>
                    <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i>{{ $product->seller_city }}</div>
                </div>
            </div>
            <div class="bg-light rounded-3 p-3 small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Rating Toko</span>
                    <span class="fw-bold"><i class="bi bi-star-fill mp-star me-1"></i>{{ number_format((float) $product->seller_rating, 2) }} / 5.00</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Tipe Layanan</span>
                    <span class="fw-semibold text-primary">{{ $isDigital ? 'Pengiriman Digital Instan' : 'Kurir Terverifikasi' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Rating dan Ulasan Produk -->
    <div class="col-lg-8">
        <div class="mp-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-chat-square-quote me-2 text-primary"></i>Ulasan Pembeli ({{ $product->reviews_count }})</h6>
                <span class="badge bg-warning bg-opacity-10 text-dark px-3 py-2 rounded-pill">
                    <i class="bi bi-star-fill mp-star me-1"></i>{{ $avgRating }}
                </span>
            </div>

            @forelse ($product->reviews as $review)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="fw-semibold small">{{ $review->user?->name ?? 'Pembeli' }}</div>
                        <small class="text-muted">{{ $review->reviewed_at?->format('d M Y') ?? $review->created_at->format('d M Y') }}</small>
                    </div>
                    <div class="mb-1 small">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill mp-star' : 'bi-star text-muted opacity-25' }}"></i>
                        @endfor
                    </div>
                    <p class="text-muted small mb-0">{{ $review->comment }}</p>
                </div>
            @empty
                <div class="text-center py-4 text-muted small">
                    <i class="bi bi-chat-dots fs-3 d-block mb-2 opacity-50"></i>
                    Belum ada ulasan untuk produk ini. Ulasan dapat diberikan setelah pesanan selesai.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Produk Terkait -->
@if ($relatedProducts->isNotEmpty())
<section>
    <h5 class="fw-bold mb-3">Produk Terkait</h5>
    <div class="row g-3">
        @foreach ($relatedProducts as $related)
            <div class="col-sm-6 col-lg-3">
                @include('components.product-card', ['product' => $related])
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
