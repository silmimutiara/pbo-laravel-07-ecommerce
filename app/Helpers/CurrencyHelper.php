<?php

namespace App\Helpers;

final class CurrencyHelper
{
    public const CURRENCY_SYMBOL = 'Rp';

    private function __construct()
    {
        // Mencegah instansiasi langsung karena seluruh method bersifat static
    }

    public static function formatRupiah(float|int $amount): string
    {
        $prefix = $amount < 0 ? '-' : '';

        return $prefix . self::CURRENCY_SYMBOL . ' ' . number_format(abs($amount), 0, ',', '.');
    }

    public static function calculatePercentage(float|int $amount, float|int $percent): float
    {
        return round(($amount * $percent) / 100, 2);
    }
}
