<?php

namespace App\Services\Admin;

use App\Exceptions\CheckoutException;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class AdminCategoryService
{
    public function listCategories(?string $keyword = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = Category::query()->withCount('products');

        if (! empty($keyword)) {
            $term = trim($keyword);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createCategory(array $data): Category
    {
        return Category::create([
            'name' => $data['name'],
            'slug' => $this->generateUniqueSlug($data['name']),
            'icon' => $data['icon'] ?: 'bi-tag',
            'description' => $data['description'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateCategory(Category $category, array $data): Category
    {
        $slug = $category->name !== $data['name']
            ? $this->generateUniqueSlug($data['name'], $category->id)
            : $category->slug;

        $category->update([
            'name' => $data['name'],
            'slug' => $slug,
            'icon' => $data['icon'] ?: 'bi-tag',
            'description' => $data['description'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        return $category->fresh();
    }

    public function deleteCategory(Category $category): void
    {
        if ($category->products()->exists()) {
            throw new CheckoutException(
                "Kategori \"{$category->name}\" tidak dapat dihapus karena masih memiliki produk terkait."
            );
        }

        $category->delete();
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Category::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
