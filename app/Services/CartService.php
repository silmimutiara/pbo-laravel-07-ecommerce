<?php

namespace App\Services;

use App\Domain\Products\Product as DomainProduct;
use App\Exceptions\CheckoutException;
use App\Interfaces\CheckoutInterface;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function getOrCreateCart(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    /**
     * Mengambil ringkasan keranjang belanja user menggunakan CheckoutInterface.
     *
     * @return array<string, mixed>
     */
    public function getCartWithSummary(User $user, CheckoutInterface $checkout): array
    {
        $cart = $this->getOrCreateCart($user);

        return [
            'cart' => $cart,
            'summary' => $checkout->calculateSummary($cart),
        ];
    }

    /**
     * Menambahkan produk ke keranjang dengan validasi stok melalui Domain Class PBO.
     */
    public function addItem(User $user, int $productId, int $quantity = 1): CartItem
    {
        if ($user->isAdmin()) {
            throw new CheckoutException('Akun Admin tidak digunakan untuk berbelanja. Silakan masuk sebagai akun Pembeli.');
        }

        return DB::transaction(function () use ($user, $productId, $quantity): CartItem {
            $product = Product::findOrFail($productId);
            $cart = $this->getOrCreateCart($user);

            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->first();

            $newQuantity = ($existingItem ? $existingItem->quantity : 0) + $quantity;

            $domainProduct = DomainProduct::fromEloquent($product);
            $domainProduct->validatePurchase($newQuantity);

            if ($existingItem) {
                $existingItem->update(['quantity' => $newQuantity]);

                return $existingItem->fresh('product');
            }

            return CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $newQuantity,
            ])->load('product');
        });
    }

    /**
     * Memperbarui jumlah item keranjang dengan validasi kepemilikan dan stok PBO.
     */
    public function updateItemQuantity(User $user, CartItem $cartItem, int $quantity): CartItem
    {
        $cartItem->loadMissing(['cart', 'product']);

        if (! $cartItem->cart || $cartItem->cart->user_id !== $user->id) {
            throw new CheckoutException('Anda tidak berhak mengubah item keranjang ini.');
        }

        if (! $cartItem->product) {
            throw new CheckoutException('Produk sudah tidak tersedia.');
        }

        $domainProduct = DomainProduct::fromEloquent($cartItem->product);
        $domainProduct->validatePurchase($quantity);

        $cartItem->update(['quantity' => $quantity]);

        return $cartItem->fresh('product');
    }

    /**
     * Menghapus item tertentu dari keranjang milik user.
     */
    public function removeItem(User $user, CartItem $cartItem): void
    {
        $cartItem->loadMissing('cart');

        if (! $cartItem->cart || $cartItem->cart->user_id !== $user->id) {
            throw new CheckoutException('Anda tidak berhak menghapus item keranjang ini.');
        }

        $cartItem->delete();
    }

    public function getTotalQuantity(?User $user): int
    {
        if (! $user || $user->isAdmin()) {
            return 0;
        }

        $cart = $user->cart;

        return $cart ? (int) $cart->items()->sum('quantity') : 0;
    }
}
