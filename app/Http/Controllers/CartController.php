<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Exceptions\InsufficientStockException;
use App\Interfaces\CheckoutInterface;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutInterface $checkoutService
    ) {}

    public function index(Request $request): View
    {
        $data = $this->cartService->getCartWithSummary($request->user(), $this->checkoutService);

        return view('cart.index', $data);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        try {
            $cartItem = $this->cartService->addItem(
                $request->user(),
                (int) $validated['product_id'],
                (int) $validated['quantity']
            );

            return back()->with(
                'success',
                "Produk \"{$cartItem->product->name}\" berhasil ditambahkan ke keranjang (total di keranjang: {$cartItem->quantity})."
            );
        } catch (InsufficientStockException|CheckoutException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        try {
            $updated = $this->cartService->updateItemQuantity(
                $request->user(),
                $cartItem,
                (int) $validated['quantity']
            );

            return redirect()->route('cart.index')
                ->with('success', "Jumlah \"{$updated->product->name}\" diperbarui menjadi {$updated->quantity}.");
        } catch (InsufficientStockException|CheckoutException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        try {
            $this->cartService->removeItem($request->user(), $cartItem);

            return redirect()->route('cart.index')
                ->with('success', 'Item berhasil dihapus dari keranjang.');
        } catch (CheckoutException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }
}
