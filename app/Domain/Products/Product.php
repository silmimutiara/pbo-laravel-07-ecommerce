<?php

namespace App\Domain\Products;

use App\Exceptions\CheckoutException;
use App\Models\Product as EloquentProduct;
use App\Traits\FormatCurrencyTrait;

abstract class Product
{
    use FormatCurrencyTrait;

    private int $id;

    private string $name;

    private float $price;

    private int $stock;

    protected EloquentProduct $model;

    protected bool $isActive;

    /** @var array<int, string> */
    protected array $lifecycleLog = [];

    private static int $destructedInstances = 0;

    public function __construct(EloquentProduct $model)
    {
        $this->model = $model;
        $this->id = (int) $model->id;
        $this->name = (string) $model->name;
        $this->setPrice((float) $model->price);
        $this->setStock((int) $model->stock);
        $this->isActive = (bool) $model->is_active;
        $this->lifecycleLog[] = "Constructed {$this->getType()} product #{$this->id}";
    }

    public function __destruct()
    {
        // Membersihkan log siklus hidup objek saat instance selesai digunakan di memori
        $this->lifecycleLog = [];
        self::$destructedInstances++;
    }

    public static function fromEloquent(EloquentProduct $model): self
    {
        return match ($model->product_type) {
            'digital' => new DigitalProduct($model),
            'physical' => new PhysicalProduct($model),
            default => throw new CheckoutException("Tipe produk '{$model->product_type}' tidak dikenali."),
        };
    }

    public static function getDestructedInstancesCount(): int
    {
        return self::$destructedInstances;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): void
    {
        if ($price < 0) {
            throw new CheckoutException('Harga produk tidak boleh bernilai negatif.');
        }

        $this->price = $price;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    protected function setStock(int $stock): void
    {
        $this->stock = max(0, $stock);
    }

    public function getFormattedPrice(): string
    {
        return $this->formatCurrency($this->price);
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function getModel(): EloquentProduct
    {
        return $this->model;
    }

    public function calculateSubtotal(int $quantity): float
    {
        if ($quantity <= 0) {
            throw new CheckoutException('Jumlah pembelian minimal 1 item.');
        }

        return round($this->price * $quantity, 2);
    }

    abstract public function getType(): string;

    abstract public function requiresShipping(): bool;

    abstract public function checkStock(int $quantity): bool;

    abstract public function validatePurchase(int $quantity): void;

    abstract public function calculateShipping(int $quantity): float;

    abstract public function calculateTotal(int $quantity): float;

    abstract public function getFulfillmentLabel(): string;
}
