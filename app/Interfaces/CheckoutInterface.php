<?php

namespace App\Interfaces;

use App\Models\Cart;
use App\Models\Order;
use App\Models\User;

interface CheckoutInterface
{
    /**
     * Menghitung ringkasan keranjang belanja berdasarkan tipe produk (fisik/digital).
     *
     * @return array<string, mixed>
     */
    public function calculateSummary(Cart $cart): array;

    /**
     * Memproses checkout dari keranjang user hingga menjadi Order dan Payment dalam transaksi database.
     *
     * @param  array<string, mixed>  $payload
     */
    public function processCheckout(User $user, array $payload): Order;
}
