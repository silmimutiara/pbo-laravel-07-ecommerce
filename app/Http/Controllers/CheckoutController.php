<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\PaymentException;
use App\Interfaces\CheckoutInterface;
use App\Models\Address;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CheckoutInterface $checkoutService,
        private readonly CartService $cartService
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $data = $this->cartService->getCartWithSummary($user, $this->checkoutService);
        $summary = $data['summary'];

        if (empty($summary['items'])) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong. Pilih produk terlebih dahulu.');
        }

        $addresses = $user->addresses()->orderByDesc('is_default')->latest()->get();

        return view('checkout.index', [
            'summary' => $summary,
            'addresses' => $addresses,
            'user' => $user,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $cart = $this->cartService->getOrCreateCart($user);
        $summary = $this->checkoutService->calculateSummary($cart);

        $rules = [
            'payment_method' => ['required', 'in:bank_transfer,e_wallet,cod'],
            'notes' => ['nullable', 'string', 'max:500'],
            'pay_now' => ['nullable', 'boolean'],
        ];

        $addressMode = $request->input('address_mode', 'saved');

        if ($summary['has_physical_items']) {
            if ($addressMode === 'saved' && $request->filled('address_id')) {
                $rules['address_id'] = ['required', 'integer', 'exists:addresses,id'];
            } else {
                $rules['recipient_name'] = ['required', 'string', 'max:150'];
                $rules['phone'] = ['required', 'string', 'max:25'];
                $rules['province'] = ['required', 'string', 'max:100'];
                $rules['city'] = ['required', 'string', 'max:100'];
                $rules['postal_code'] = ['required', 'string', 'max:15'];
                $rules['full_address'] = ['required', 'string', 'max:500'];
            }
        }

        $validated = $request->validate($rules);

        try {
            $payload = [
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'pay_now' => $request->boolean('pay_now'),
            ];

            if ($summary['has_physical_items']) {
                if ($addressMode === 'saved' && ! empty($validated['address_id'])) {
                    $payload['address_id'] = (int) $validated['address_id'];
                } else {
                    if ($request->boolean('save_address')) {
                        $savedAddress = Address::create([
                            'user_id' => $user->id,
                            'label' => $request->input('address_label', 'Alamat Baru'),
                            'recipient_name' => $validated['recipient_name'],
                            'phone' => $validated['phone'],
                            'province' => $validated['province'],
                            'city' => $validated['city'],
                            'postal_code' => $validated['postal_code'],
                            'full_address' => $validated['full_address'],
                            'is_default' => ! $user->addresses()->exists(),
                        ]);
                        $payload['address_id'] = $savedAddress->id;
                    } else {
                        $payload['recipient_name'] = $validated['recipient_name'];
                        $payload['phone'] = $validated['phone'];
                        $payload['province'] = $validated['province'];
                        $payload['city'] = $validated['city'];
                        $payload['postal_code'] = $validated['postal_code'];
                        $payload['full_address'] = $validated['full_address'];
                    }
                }
            }

            $order = $this->checkoutService->processCheckout($user, $payload);

            return redirect()->route('orders.show', $order)
                ->with('success', "Pesanan {$order->order_number} berhasil dibuat!");
        } catch (InsufficientStockException|CheckoutException|PaymentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
