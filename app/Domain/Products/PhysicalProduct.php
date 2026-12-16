<?php

namespace App\Domain\Products;

use App\Exceptions\CheckoutException;
use App\Exceptions\InsufficientStockException;
use App\Models\Product as EloquentProduct;

class PhysicalProduct extends Product
{
    private int $weightGrams;

    private float $ratePerKg = 15000.0;

    public function __construct(EloquentProduct $model)
    {
        parent::__construct($model);
        $this->weightGrams = max(100, (int) $model->weight_grams);
    }

    public function getWeightGrams(): int
    {
        return $this->weightGrams;
    }

    public function getType(): string
    {
        return 'physical';
    }

    public function requiresShipping(): bool
    {
        return true;
    }

    public function checkStock(int $quantity): bool
    {
        return $this->isActive() && $quantity > 0 && $this->getStock() >= $quantity;
    }

    public function validatePurchase(int $quantity): void
    {
        if (! $this->isActive()) {
            throw new CheckoutException("Produk \"{$this->getName()}\" sedang tidak aktif.");
        }

        if ($quantity <= 0) {
            throw new CheckoutException('Jumlah pembelian minimal 1 item.');
        }

        if ($this->getStock() < $quantity) {
            throw new InsufficientStockException(
                $this->getName(),
                $quantity,
                $this->getStock()
            );
        }
    }

    public function calculateShipping(int $quantity): float
    {
        if ($quantity <= 0) {
            return 0.0;
        }

        $totalWeightKg = ($this->weightGrams * $quantity) / 1000;
        $billableKg = (int) max(1, ceil($totalWeightKg));

        return (float) ($billableKg * $this->ratePerKg);
    }

    public function calculateTotal(int $quantity): float
    {
        return $this->calculateSubtotal($quantity) + $this->calculateShipping($quantity);
    }

    public function getFulfillmentLabel(): string
    {
        return 'Pengiriman Kurir (Produk Fisik)';
    }
}
