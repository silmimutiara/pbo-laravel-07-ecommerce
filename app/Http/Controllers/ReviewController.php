<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Models\Order;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function __construct(
        private readonly ReviewService $reviewService
    ) {}

    public function store(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('review', $order);

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        try {
            $this->reviewService->submitReview(
                $request->user(),
                $order,
                (int) $validated['product_id'],
                (int) $validated['rating'],
                $validated['comment']
            );

            return redirect()->route('orders.show', $order)
                ->with('success', 'Terima kasih! Ulasan dan rating Anda telah dipublikasikan.');
        } catch (CheckoutException $e) {
            return redirect()->route('orders.show', $order)->with('error', $e->getMessage());
        }
    }
}
