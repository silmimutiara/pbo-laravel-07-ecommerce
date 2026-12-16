<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    private string $productName;

    private int $requestedQuantity;

    private int $availableStock;

    public function __construct(string $productName, int $requestedQuantity, int $availableStock)
    {
        $this->productName = $productName;
        $this->requestedQuantity = $requestedQuantity;
        $this->availableStock = $availableStock;

        $message = "Stok produk \"{$productName}\" tidak mencukupi. Diminta: {$requestedQuantity}, tersedia: {$availableStock}.";

        parent::__construct($message);
    }

    public function getProductName(): string
    {
        return $this->productName;
    }

    public function getRequestedQuantity(): int
    {
        return $this->requestedQuantity;
    }

    public function getAvailableStock(): int
    {
        return $this->availableStock;
    }
}
