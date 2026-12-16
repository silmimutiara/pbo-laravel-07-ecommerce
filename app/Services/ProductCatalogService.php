<?php

namespace App\Services;

use App\Domain\Products\Product as DomainProduct;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductCatalogService
{
    /**
     * Mengambil data utama untuk halaman beranda marketplace.
     *
     * @return array<string, mixed>
     */
    public function getHomepageData(): array
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $baseQuery = Product::query()
            ->where('is_active', true)
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        $newestProducts = (clone $baseQuery)
            ->latest()
            ->take(8)
            ->get();

        $bestSellerProducts = (clone $baseQuery)
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        $recommendedProducts = (clone $baseQuery)
            ->where('is_recommended', true)
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        return [
            'categories' => $categories,
            'newestProducts' => $newestProducts,
            'bestSellerProducts' => $bestSellerProducts,
            'recommendedProducts' => $recommendedProducts,
        ];
    }

    /**
     * Mencari dan memfilter produk berdasarkan kata kunci, kategori, tipe, rentang harga, dan urutan.
     *
     * @param  array<string, mixed>  $filters
     */
    public function searchProducts(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        $query = Product::query()
            ->where('is_active', true)
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if (! empty($filters['q'])) {
            $keyword = trim((string) $filters['q']);
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('seller_name', 'like', "%{$keyword}%")
                    ->orWhereHas('category', fn ($cat) => $cat->where('name', 'like', "%{$keyword}%"));
            });
        }

        if (! empty($filters['category'])) {
            $categorySlug = (string) $filters['category'];
            $query->whereHas('category', fn ($cat) => $cat->where('slug', $categorySlug));
        }

        if (! empty($filters['type']) && in_array($filters['type'], ['physical', 'digital'], true)) {
            $query->where('product_type', $filters['type']);
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '' && is_numeric($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '' && is_numeric($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        $sort = $filters['sort'] ?? 'latest';
        match ($sort) {
            'bestseller' => $query->orderByDesc('sold_count'),
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            default => $query->latest(),
        };

        return $query->paginate($perPage)->withQueryString();
    }

    public function getActiveCategories(): Collection
    {
        return Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();
    }

    /**
     * Mengambil detail produk lengkap dengan objek Domain PBO, ulasan, dan produk terkait.
     *
     * @return array<string, mixed>
     */
    public function getProductDetail(string $slug): array
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'reviews' => fn ($q) => $q->with('user')->latest('reviewed_at')])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->firstOrFail();

        $domainProduct = DomainProduct::fromEloquent($product);

        $relatedProducts = Product::query()
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        return [
            'product' => $product,
            'domainProduct' => $domainProduct,
            'estimatedShippingOneUnit' => $domainProduct->calculateShipping(1),
            'fulfillmentLabel' => $domainProduct->getFulfillmentLabel(),
            'relatedProducts' => $relatedProducts,
        ];
    }
}
