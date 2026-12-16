<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'product_type',
        'price',
        'stock',
        'weight_grams',
        'digital_file_path',
        'digital_file_name',
        'image',
        'description',
        'seller_name',
        'seller_city',
        'seller_rating',
        'is_active',
        'is_recommended',
        'sold_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'weight_grams' => 'integer',
            'seller_rating' => 'decimal:2',
            'is_active' => 'boolean',
            'is_recommended' => 'boolean',
            'sold_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function isPhysical(): bool
    {
        return $this->product_type === 'physical';
    }

    public function isDigital(): bool
    {
        return $this->product_type === 'digital';
    }
}
