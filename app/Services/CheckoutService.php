<?php

namespace App\Services;

use App\Domain\Products\Product as DomainProduct;
use App\Exceptions\CheckoutException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\PaymentException;
use App\Interfaces\CheckoutInterface;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product as EloquentProduct;
use App\Models\User;
use App\Traits\FormatCurrencyTrait;
use Illuminate\Support\Facades\DB;

class CheckoutService implements CheckoutInterface
{
    use FormatCurrencyTrait;

    public function __construct(
        private readonly OrderProcessor $orderProcessor,
        private readonly PaymentService $paymentService
    ) {}

    /**
     * Menghitung ringkasan keranjang menggunakan Domain Product secara polimorfik.
     *
     * @return array<string, mixed>
     */
    public function calculateSummary(Cart $cart): array
    {
        $cart->loadMissing('items.product.category');

        $lineItems = [];
        $subtotal = 0.0;
        $shippingCost = 0.0;
        $hasPhysicalItems = false;
        $hasDigitalItems = false;

        foreach ($cart->items as $cartItem) {
            if (! $cartItem->product) {
                continue;
            }

            $domainProduct = DomainProduct::fromEloquent($cartItem->product);
            $qty = (int) $cartItem->quantity;

            $itemSubtotal = $domainProduct->calculateSubtotal($qty);
            $itemShipping = $domainProduct->calculateShipping($qty);
            $itemTotal = $domainProduct->calculateTotal($qty);

            $subtotal += $itemSubtotal;
            $shippingCost += $itemShipping;

            if ($domainProduct->requiresShipping()) {
                $hasPhysicalItems = true;
            } else {
                $hasDigitalItems = true;
            }

            $lineItems[] = [
                'cart_item' => $cartItem,
                'domain' => $domainProduct,
                'quantity' => $qty,
                'subtotal' => $itemSubtotal,
                'shipping' => $itemShipping,
                'total' => $itemTotal,
                'formatted_price' => $domainProduct->getFormattedPrice(),
                'formatted_subtotal' => $this->formatCurrency($itemSubtotal),
                'formatted_shipping' => $this->formatCurrency($itemShipping),
                'fulfillment_label' => $domainProduct->getFulfillmentLabel(),
            ];
        }

        $totalAmount = $subtotal + $shippingCost;

        $allowedPaymentMethods = $hasPhysicalItems
            ? ['bank_transfer', 'e_wallet', 'cod']
            : ['bank_transfer', 'e_wallet'];

        return [
            'items' => $lineItems,
            'has_physical_items' => $hasPhysicalItems,
            'has_digital_items' => $hasDigitalItems,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total_amount' => $totalAmount,
            'formatted_subtotal' => $this->formatCurrency($subtotal),
            'formatted_shipping_cost' => $this->formatCurrency($shippingCost),
            'formatted_total_amount' => $this->formatCurrency($totalAmount),
            'allowed_payment_methods' => $allowedPaymentMethods,
        ];
    }

    /**
     * Menjalankan proses checkout lengkap dalam database transaction dengan penanganan exception bisnis.
     *
     * @param  array<string, mixed>  $payload
     */
    public function processCheckout(User $user, array $payload): Order
    {
        try {
            return DB::transaction(function () use ($user, $payload) {
                $cart = $user->cart()->with('items')->first();

                if (! $cart || $cart->items->isEmpty()) {
                    throw new CheckoutException('Keranjang belanja Anda masih kosong.');
                }

                $productIds = $cart->items->pluck('product_id')->all();
                $lockedProducts = EloquentProduct::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $lineItems = [];
                $subtotal = 0.0;
                $shippingCost = 0.0;
                $hasPhysicalItems = false;

                foreach ($cart->items as $cartItem) {
                    $productModel = $lockedProducts->get($cartItem->product_id);

                    if (! $productModel) {
                        throw new CheckoutException('Salah satu produk di keranjang sudah tidak tersedia.');
                    }

                    $domainProduct = DomainProduct::fromEloquent($productModel);
                    $qty = (int) $cartItem->quantity;

                    // Validasi stok dan status produk melalui Domain Class (bisa melempar InsufficientStockException / CheckoutException)
                    $domainProduct->validatePurchase($qty);

                    $itemSubtotal = $domainProduct->calculateSubtotal($qty);
                    $itemShipping = $domainProduct->calculateShipping($qty);

                    $subtotal += $itemSubtotal;
                    $shippingCost += $itemShipping;

                    if ($domainProduct->requiresShipping()) {
                        $hasPhysicalItems = true;
                    }

                    $lineItems[] = [
                        'domain' => $domainProduct,
                        'quantity' => $qty,
                        'subtotal' => $itemSubtotal,
                        'shipping' => $itemShipping,
                    ];
                }

                $address = null;
                $manualAddress = null;

                if ($hasPhysicalItems) {
                    if (! empty($payload['address_id'])) {
                        $address = Address::where('id', $payload['address_id'])
                            ->where('user_id', $user->id)
                            ->first();

                        if (! $address) {
                            throw new CheckoutException('Alamat pengiriman yang dipilih tidak ditemukan.');
                        }
                    } elseif (! empty($payload['full_address']) && ! empty($payload['recipient_name']) && ! empty($payload['phone'])) {
                        $manualAddress = [
                            'recipient_name' => (string) $payload['recipient_name'],
                            'phone' => (string) $payload['phone'],
                            'full_address' => trim(
                                ($payload['full_address'] ?? '') .
                                (! empty($payload['city']) ? ', ' . $payload['city'] : '') .
                                (! empty($payload['province']) ? ', ' . $payload['province'] : '') .
                                (! empty($payload['postal_code']) ? ' ' . $payload['postal_code'] : '')
                            ),
                        ];
                    } else {
                        throw new CheckoutException('Alamat pengiriman wajib diisi karena pesanan memuat produk fisik.');
                    }
                }

                $totalAmount = $subtotal + $shippingCost;

                $order = $this->orderProcessor->createOrderFromDomainItems(
                    user: $user,
                    lineItems: $lineItems,
                    address: $address,
                    subtotal: $subtotal,
                    shippingCost: $shippingCost,
                    totalAmount: $totalAmount,
                    notes: $payload['notes'] ?? null,
                    manualAddress: $manualAddress
                );

                $paymentMethod = (string) ($payload['payment_method'] ?? '');
                $autoConfirmPaid = (bool) ($payload['pay_now'] ?? false);

                $this->paymentService->createSimulatedPayment($order, $paymentMethod, $autoConfirmPaid);

                $cart->items()->delete();

                return $order->fresh(['items.product', 'payment', 'notifications']);
            });
        } catch (InsufficientStockException|CheckoutException|PaymentException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new CheckoutException('Terjadi kesalahan saat memproses checkout: ' . $e->getMessage(), 0, $e);
        }
    }
}
