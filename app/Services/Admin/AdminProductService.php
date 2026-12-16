<?php

namespace App\Services\Admin;

use App\Domain\Products\Product as DomainProduct;
use App\Exceptions\CheckoutException;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductService
{
    /**
     * @param array<string, mixed> $filters
     */
    public function listProducts(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Product::query()
            ->with('category')
            ->withCount('reviews');

        if (!empty($filters['q'])) {
            $term = trim((string) $filters['q']);

            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%")
                    ->orWhere('seller_name', 'like', "%{$term}%");
            });
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (
            !empty($filters['product_type']) &&
            in_array($filters['product_type'], ['physical', 'digital'], true)
        ) {
            $query->where('product_type', $filters['product_type']);
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('is_active', (bool) $filters['status']);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createProduct(
        array $data,
        ?UploadedFile $imageFile = null,
        ?UploadedFile $digitalFile = null
    ): Product {
        if ($data['product_type'] === 'digital' && $digitalFile === null) {
            throw new CheckoutException(
                'Produk digital wajib mengunggah file digital.'
            );
        }

        return DB::transaction(function () use ($data, $imageFile, $digitalFile): Product {
            $imagePath = $imageFile
                ? $this->storeProductImage($imageFile)
                : null;

            [$digitalPath, $digitalName] = $digitalFile
                ? $this->storeDigitalFile($digitalFile)
                : [null, null];

            $isDigital = $data['product_type'] === 'digital';

            $product = Product::create([
                'category_id' => (int) $data['category_id'],
                'name' => $data['name'],
                'slug' => $this->generateUniqueSlug($data['name']),
                'sku' => strtoupper(trim((string) $data['sku'])),
                'product_type' => $data['product_type'],
                'price' => (float) $data['price'],
                'stock' => $isDigital ? 9999 : (int) ($data['stock'] ?? 0),
                'weight_grams' => $isDigital ? 0 : (int) ($data['weight_grams'] ?? 100),
                'digital_file_path' => $isDigital ? $digitalPath : null,
                'digital_file_name' => $isDigital ? $digitalName : null,
                'image' => $imagePath,
                'description' => $data['description'],
                'seller_name' => $data['seller_name'] ?: 'Marketplace Official Store',
                'seller_city' => $isDigital
                    ? 'Digital Delivery'
                    : ($data['seller_city'] ?: 'Bandar Lampung'),
                'seller_rating' => 4.90,
                'is_active' => (bool) ($data['is_active'] ?? true),
                'is_recommended' => (bool) ($data['is_recommended'] ?? false),
                'sold_count' => 0,
            ]);

            DomainProduct::fromEloquent($product);

            return $product;
        });
    }

    /**
     * @param array<string, mixed> $data
     */
    public function updateProduct(
        Product $product,
        array $data,
        ?UploadedFile $imageFile = null,
        ?UploadedFile $digitalFile = null
    ): Product {
        $isDigital = $data['product_type'] === 'digital';

        if (
            $isDigital &&
            $digitalFile === null &&
            empty($product->digital_file_path)
        ) {
            throw new CheckoutException(
                'Produk digital wajib memiliki file digital.'
            );
        }

        return DB::transaction(function () use (
            $product,
            $data,
            $imageFile,
            $digitalFile,
            $isDigital
        ): Product {
            $imagePath = $product->image;

            if ($imageFile !== null) {
                $newImagePath = $this->storeProductImage($imageFile);

                $this->deletePublicImageIfExists($product->image);

                $imagePath = $newImagePath;
            }

            $digitalPath = $product->digital_file_path;
            $digitalName = $product->digital_file_name;

            if ($isDigital) {
                if ($digitalFile !== null) {
                    $this->deleteDigitalFileIfExists(
                        $product->digital_file_path
                    );

                    [$digitalPath, $digitalName] = $this->storeDigitalFile(
                        $digitalFile
                    );
                }
            } else {
                $this->deleteDigitalFileIfExists(
                    $product->digital_file_path
                );

                $digitalPath = null;
                $digitalName = null;
            }

            $slug = $product->name !== $data['name']
                ? $this->generateUniqueSlug($data['name'], $product->id)
                : $product->slug;

            $product->update([
                'category_id' => (int) $data['category_id'],
                'name' => $data['name'],
                'slug' => $slug,
                'sku' => strtoupper(trim((string) $data['sku'])),
                'product_type' => $data['product_type'],
                'price' => (float) $data['price'],
                'stock' => $isDigital ? 9999 : (int) ($data['stock'] ?? 0),
                'weight_grams' => $isDigital ? 0 : (int) ($data['weight_grams'] ?? 100),
                'digital_file_path' => $digitalPath,
                'digital_file_name' => $digitalName,
                'image' => $imagePath,
                'description' => $data['description'],
                'seller_name' => $data['seller_name'] ?: 'Marketplace Official Store',
                'seller_city' => $isDigital
                    ? 'Digital Delivery'
                    : ($data['seller_city'] ?: 'Bandar Lampung'),
                'is_active' => (bool) ($data['is_active'] ?? false),
                'is_recommended' => (bool) ($data['is_recommended'] ?? false),
            ]);

            $freshProduct = $product->fresh();

            DomainProduct::fromEloquent($freshProduct);

            return $freshProduct;
        });
    }

    public function deleteProduct(Product $product): void
    {
        if ($product->orderItems()->exists()) {
            throw new CheckoutException(
                "Produk \"{$product->name}\" sudah memiliki riwayat transaksi pesanan dan tidak dapat dihapus demi menjaga integritas data. Silakan nonaktifkan status produk sebagai gantinya."
            );
        }

        DB::transaction(function () use ($product): void {
            $this->deletePublicImageIfExists($product->image);

            $this->deleteDigitalFileIfExists(
                $product->digital_file_path
            );

            $product->cartItems()->delete();
            $product->delete();
        });
    }

    /**
     * Simpan gambar ke storage/app/public/products.
     */
    private function storeProductImage(UploadedFile $imageFile): string
    {
        return $imageFile->store('products', 'public');
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function storeDigitalFile(UploadedFile $digitalFile): array
    {
        $originalName = $digitalFile->getClientOriginalName();
        $safeExt = $digitalFile->getClientOriginalExtension();

        $storedName = 'digital-' .
            now()->format('YmdHis') .
            '-' .
            Str::random(8) .
            '.' .
            $safeExt;

        $path = $digitalFile->storeAs(
            'digital_products',
            $storedName
        );

        return [$path, $originalName];
    }

    private function deletePublicImageIfExists(?string $relativePath): void
    {
        if (
            $relativePath &&
            Storage::disk('public')->exists($relativePath)
        ) {
            Storage::disk('public')->delete($relativePath);
        }
    }

    private function deleteDigitalFileIfExists(?string $storagePath): void
    {
        if ($storagePath && Storage::exists($storagePath)) {
            Storage::delete($storagePath);
        }
    }

    private function generateUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($q) => $q->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
