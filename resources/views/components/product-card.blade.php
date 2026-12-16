
@php
    $avgRating = $product->reviews_avg_rating
        ? number_format((float) $product->reviews_avg_rating, 1)
        : 'Baru';

    $reviewsCount = (int) ($product->reviews_count ?? 0);
    $isDigital = $product->isDigital();

    $imageUrl = $product->image
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($product->image)
        : null;

    $imageExists = $product->image
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image);
@endphp

<div class="mp-product-card h-100 d-flex flex-column">
    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
        <div class="mp-product-thumb {{ $isDigital ? 'mp-thumb-digital' : 'mp-thumb-physical' }}">

            @if ($imageExists)
                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $product->name }}"
                    style="width: 100%; height: 100%; object-fit: cover;"
                >
            @else
                <div class="text-center px-3">
                    <i class="bi {{ $isDigital ? 'bi-cloud-arrow-down-fill' : 'bi-box-seam-fill' }} display-4 d-block mb-1 opacity-75"></i>
                    <span class="small fw-semibold opacity-75">
                        {{ $product->category?->name ?? 'Marketplace' }}
                    </span>
                </div>
            @endif

            <span class="mp-type-badge {{ $isDigital ? 'bg-primary text-white' : 'bg-white text-primary shadow-sm' }}">
                <i class="bi {{ $isDigital ? 'bi-lightning-charge-fill' : 'bi-truck' }} me-1"></i>
                {{ $isDigital ? 'Digital' : 'Fisik' }}
            </span>
        </div>
    </a>

    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="text-muted mb-1" style="font-size: 0.75rem;">
            {{ $product->category?->name ?? 'Umum' }}
        </div>

        <a href="{{ route('products.show', $product->slug) }}"
           class="text-decoration-none text-dark fw-bold mb-2 lh-sm"
           style="min-height: 2.5rem;">
            {{ \Illuminate\Support\Str::limit($product->name, 52) }}
        </a>

        <div class="fs-5 fw-extrabold mb-2" style="color: var(--mp-primary);">
            {{ \App\Helpers\CurrencyHelper::formatRupiah($product->price) }}
        </div>

        <div class="d-flex align-items-center justify-content-between text-muted small mb-3">
            <span>
                <i class="bi bi-star-fill mp-star me-1"></i>{{ $avgRating }}

                @if ($reviewsCount > 0)
                    <span>({{ $reviewsCount }})</span>
                @endif
            </span>

            <span>Terjual {{ $product->sold_count }}</span>
        </div>

        <div class="mt-auto pt-2 border-top">
            <div class="d-flex align-items-center justify-content-between small text-muted mb-2">
                <span class="text-truncate me-2">
                    <i class="bi bi-shop me-1"></i>{{ $product->seller_name }}
                </span>

                @if (! $isDigital)
                    <span class="badge {{ $product->stock > 0 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                        Stok: {{ $product->stock }}
                    </span>
                @else
                    <span class="badge bg-info bg-opacity-10 text-primary">
                        Bebas Ongkir
                    </span>
                @endif
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('products.show', $product->slug) }}"
                   class="btn btn-light border btn-sm rounded-3 flex-grow-1 fw-semibold">
                    Detail
                </a>

                @if (! auth()->check() || ! auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('cart.add') }}">
                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">

                        <button type="submit"
                                class="btn btn-mp-primary btn-sm rounded-3 px-3"
                                title="Tambah ke Keranjang"
                                {{ (! $isDigital && $product->stock < 1) ? 'disabled' : '' }}>
                            <i class="bi bi-cart-plus"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
