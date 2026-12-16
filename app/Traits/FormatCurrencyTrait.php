<?php

namespace App\Traits;

use App\Helpers\CurrencyHelper;

trait FormatCurrencyTrait
{
    public function formatCurrency(float|int $amount): string
    {
        return CurrencyHelper::formatRupiah($amount);
    }
}
