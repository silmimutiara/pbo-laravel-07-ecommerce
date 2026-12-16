<?php

namespace App\Services;

use App\Exceptions\CheckoutException;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;

class ReviewService
{
    /**
     * Menyimpan ulasan pembeli dengan validasi kepemilikan pesanan, status selesai, dan anti-duplikat.
     */
    public function submitReview(User $user, Order $order, int $productId, int $rating, string $comment): Review
    {
        if ($order->user_id !== $user->id) {
            throw new CheckoutException('Anda tidak berhak mengulas pesanan milik pengguna lain.');
        }

        if ($order->status !== 'completed') {
            throw new CheckoutException('Ulasan hanya dapat diberikan setelah pesanan berstatus Selesai.');
        }

        $hasItem = $order->items()->where('product_id', $productId)->exists();
        if (! $hasItem) {
            throw new CheckoutException('Produk yang dipilih tidak terdapat pada pesanan ini.');
        }

        $alreadyReviewed = Review::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->where('order_id', $order->id)
            ->exists();

        if ($alreadyReviewed) {
            throw new CheckoutException('Anda sudah memberikan ulasan untuk produk pada pembelian ini.');
        }

        Product::findOrFail($productId);

        return Review::create([
            'user_id' => $user->id,
            'product_id' => $productId,
            'order_id' => $order->id,
            'rating' => $rating,
            'comment' => trim($comment),
            'reviewed_at' => now(),
        ]);
    }
}
