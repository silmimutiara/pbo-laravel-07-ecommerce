<?php

namespace App\Domain\Products;

use App\Exceptions\CheckoutException;
use App\Models\Product as EloquentProduct;

class DigitalProduct extends Product
{
    private ?string $digitalFilePath;

    private ?string $digitalFileName;

    public function __construct(EloquentProduct $model)
    {
        parent::__construct($model);
        $this->digitalFilePath = $model->digital_file_path;
        $this->digitalFileName = $model->digital_file_name;
    }

    public function getDigitalFilePath(): ?string
    {
        return $this->digitalFilePath;
    }

    public function getDigitalFileName(): ?string
    {
        return $this->digitalFileName;
    }

    public function getType(): string
    {
        return 'digital';
    }

    public function requiresShipping(): bool
    {
        return false;
    }

    public function checkStock(int $quantity): bool
    {
        return $this->isActive() && $quantity > 0 && ! empty($this->digitalFilePath);
    }

    public function validatePurchase(int $quantity): void
    {
        if (! $this->isActive()) {
            throw new CheckoutException("Produk digital \"{$this->getName()}\" sedang tidak aktif.");
        }

        if ($quantity <= 0) {
            throw new CheckoutException('Jumlah pembelian minimal 1 item.');
        }

        if (empty($this->digitalFilePath)) {
            throw new CheckoutException("File unduhan untuk \"{$this->getName()}\" belum tersedia.");
        }
    }

    public function calculateShipping(int $quantity): float
    {
        // Produk digital tidak memerlukan pengiriman fisik sehingga biaya ongkir selalu 0
        return 0.0;
    }

    public function calculateTotal(int $quantity): float
    {
        return $this->calculateSubtotal($quantity);
    }

    public function getFulfillmentLabel(): string
    {
        return 'Unduhan Instan (Produk Digital)';
    }
}
