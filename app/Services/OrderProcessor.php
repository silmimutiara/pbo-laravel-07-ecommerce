<?php

namespace App\Services;

use App\Domain\Products\Product as DomainProduct;
use App\Exceptions\CheckoutException;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderNotification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderProcessor
{
    public const ALLOWED_ORDER_STATUSES = [
        'pending_payment',
        'processing',
        'shipped',
        'completed',
        'cancelled',
    ];

    public const ALLOWED_SHIPPING_STATUSES = [
        'not_required',
        'pending',
        'packed',
        'shipped',
        'delivered',
    ];

    /**
     * @param  array<int, array{domain: DomainProduct, quantity: int, subtotal: float, shipping: float}>  $lineItems
     */
    public function createOrderFromDomainItems(
        User $user,
        array $lineItems,
        ?Address $address,
        float $subtotal,
        float $shippingCost,
        float $totalAmount,
        ?string $notes = null,
        ?array $manualAddress = null
    ): Order {
        if (empty($lineItems)) {
            throw new CheckoutException('Tidak ada item untuk diproses menjadi pesanan.');
        }

        $hasPhysical = false;
        $hasDigital = false;

        foreach ($lineItems as $line) {
            if ($line['domain']->requiresShipping()) {
                $hasPhysical = true;
            } else {
                $hasDigital = true;
            }
        }

        $recipientName = null;
        $shippingPhone = null;
        $shippingAddressText = null;

        if ($hasPhysical) {
            if ($address !== null) {
                $recipientName = $address->recipient_name;
                $shippingPhone = $address->phone;
                $shippingAddressText = $address->formattedAddress();
            } elseif ($manualAddress !== null) {
                $recipientName = $manualAddress['recipient_name'] ?? $user->name;
                $shippingPhone = $manualAddress['phone'] ?? ($user->phone ?? '-');
                $shippingAddressText = $manualAddress['full_address'] ?? '';
            }
        }

        $order = Order::create([
            'order_number' => $this->generateOrderNumber(),
            'user_id' => $user->id,
            'address_id' => $hasPhysical ? $address?->id : null,
            'has_physical_items' => $hasPhysical,
            'has_digital_items' => $hasDigital,
            'shipping_recipient_name' => $recipientName,
            'shipping_phone' => $shippingPhone,
            'shipping_address_text' => $shippingAddressText,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total_amount' => $totalAmount,
            'status' => 'pending_payment',
            'shipping_status' => $hasPhysical ? 'pending' : 'not_required',
            'notes' => $notes,
        ]);

        foreach ($lineItems as $line) {
            /** @var DomainProduct $domainProduct */
            $domainProduct = $line['domain'];
            $eloquentProduct = $domainProduct->getModel();
            $quantity = $line['quantity'];

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $domainProduct->getId(),
                'product_name' => $domainProduct->getName(),
                'product_type' => $domainProduct->getType(),
                'unit_price' => $domainProduct->getPrice(),
                'quantity' => $quantity,
                'subtotal' => $line['subtotal'],
                'shipping_cost' => $line['shipping'],
                'download_count' => 0,
            ]);

            if ($domainProduct->requiresShipping()) {
                $eloquentProduct->decrement('stock', $quantity);
            }

            $eloquentProduct->increment('sold_count', $quantity);
        }

        $this->createNotification(
            $order,
            'Pesanan Berhasil Dibuat',
            "Pesanan {$order->order_number} berhasil dibuat dengan total Rp " . number_format($totalAmount, 0, ',', '.') . '.'
        );

        return $order;
    }

    public function updateOrderStatus(
        Order $order,
        string $status,
        ?string $shippingStatus = null,
        ?string $trackingNumber = null
    ): Order {
        if (! in_array($status, self::ALLOWED_ORDER_STATUSES, true)) {
            throw new CheckoutException("Status pesanan '{$status}' tidak valid.");
        }

        $resolvedShippingStatus = $order->has_physical_items
            ? ($shippingStatus ?? $order->shipping_status)
            : 'not_required';

        if (! in_array($resolvedShippingStatus, self::ALLOWED_SHIPPING_STATUSES, true)) {
            throw new CheckoutException("Status pengiriman '{$resolvedShippingStatus}' tidak valid.");
        }

        return DB::transaction(function () use ($order, $status, $resolvedShippingStatus, $trackingNumber): Order {
            $order->loadMissing(['items.product', 'payment']);
            $previousStatus = $order->status;

            if ($previousStatus === 'completed' && $status === 'cancelled') {
                throw new CheckoutException('Pesanan yang sudah selesai tidak dapat dibatalkan.');
            }

            if ($status === 'cancelled' && $previousStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        if ($item->product_type === 'physical') {
                            $item->product->increment('stock', $item->quantity);
                        }
                        if ($item->product->sold_count >= $item->quantity) {
                            $item->product->decrement('sold_count', $item->quantity);
                        }
                    }
                }

                if ($order->payment && $order->payment->status === 'pending') {
                    $order->payment->update([
                        'status' => 'failed',
                        'simulation_note' => 'Pembayaran dibatalkan karena pesanan dibatalkan.',
                    ]);
                }
            }

            $order->update([
                'status' => $status,
                'shipping_status' => $resolvedShippingStatus,
                'tracking_number' => $order->has_physical_items ? ($trackingNumber ?? $order->tracking_number) : null,
            ]);

            $statusLabels = [
                'pending_payment' => 'Menunggu Pembayaran',
                'processing' => 'Sedang Diproses',
                'shipped' => 'Sedang Dikirim',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];

            $label = $statusLabels[$status] ?? $status;
            $trackingInfo = $order->tracking_number ? " (Resi: {$order->tracking_number})" : '';

            $this->createNotification(
                $order,
                "Status Pesanan: {$label}",
                "Status pesanan {$order->order_number} diperbarui menjadi {$label}{$trackingInfo}."
            );

            return $order->fresh(['items.product', 'payment']);
        });
    }

    public function createNotification(Order $order, string $title, string $message): OrderNotification
    {
        return OrderNotification::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'title' => $title,
            'message' => $message,
            'is_read' => false,
        ]);
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
