@extends('layouts.app')

@section('title', 'Katalog Produk — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Katalog Marketplace</h3>
        <p class="text-muted small mb-0">
            Menampilkan {{ $products->total() }} produk aktif
            @if (! empty($filters['q']))
                untuk pencarian "<strong>{{ $filters['q'] }}</strong>"
            @endif
        </p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-light border btn-sm rounded-3">
        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
    </a>
</div>

<div class="row g-4">
    <!-- Sidebar Filter -->
    <div class="col-lg-3">
        <div class="mp-card p-3 p-md-4 sticky-lg-top" style="top: 84px;">
            <h6 class="fw-bold mb-3"><i class="bi bi-funnel me-2 text-primary"></i>Filter Produk</h6>

            <form action="{{ route('products.index') }}" method="GET">
                <div class="mb-3">
                    <label for="filter_q" class="form-label small fw-semibold">Kata Kunci</label>
                    <input type="text" id="filter_q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Nama produk / toko...">
                </div>

                <div class="mb-3">
                    <label for="filter_category" class="form-label small fw-semibold">Kategori</label>
                    <select id="filter_category" name="category" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" {{ ($filters['category'] ?? '') === $category->slug ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="filter_type" class="form-label small fw-semibold">Tipe Produk (Smart System)</label>
                    <select id="filter_type" name="type" class="form-select form-select-sm">
                        <option value="">Semua Tipe</option>
                        <option value="physical" {{ ($filters['type'] ?? '') === 'physical' ? 'selected' : '' }}>Produk Fisik (Kirim Kurir)</option>
                        <option value="digital" {{ ($filters['type'] ?? '') === 'digital' ? 'selected' : '' }}>Produk Digital (Unduh Instan)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Rentang Harga (Rp)</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" min="0" class="form-control form-control-sm" placeholder="Min">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" min="0" class="form-control form-control-sm" placeholder="Maks">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="filter_sort" class="form-label small fw-semibold">Urutkan</label>
                    <select id="filter_sort" name="sort" class="form-select form-select-sm">
                        <option value="latest" {{ ($filters['sort'] ?? 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="bestseller" {{ ($filters['sort'] ?? '') === 'bestseller' ? 'selected' : '' }}>Terlaris</option>
                        <option value="price_asc" {{ ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="rating" {{ ($filters['sort'] ?? '') === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-mp-primary btn-sm w-100 py-2">
                    <i class="bi bi-search me-1"></i>Terapkan Filter
                </button>
            </form>
        </div>
    </div>

    <!-- Grid Hasil Produk -->
    <div class="col-lg-9">
        @if ($products->isEmpty())
            <div class="mp-card p-5 text-center">
                <i class="bi bi-search fs-1 text-muted opacity-50 d-block mb-3"></i>
                <h5 class="fw-bold mb-1">Produk tidak ditemukan</h5>
                <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau reset filter kategori dan harga.</p>
                <a href="{{ route('products.index') }}" class="btn btn-mp-outline btn-sm px-4">Lihat Semua Produk</a>
            </div>
        @else
            <div class="row g-3">
                @foreach ($products as $product)
                    <div class="col-sm-6 col-xl-4">
                        @include('components.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
