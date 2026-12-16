<?php

namespace App\Services;

use App\Exceptions\PaymentException;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public const ALLOWED_METHODS = [
        'bank_transfer',
        'e_wallet',
        'cod',
    ];

    public const ALLOWED_STATUSES = [
        'pending',
        'paid',
        'failed',
        'refunded',
    ];

    public function __construct(
        private readonly OrderProcessor $orderProcessor
    ) {}

    public function createSimulatedPayment(Order $order, string $method, bool $autoConfirmPaid = false): Payment
    {
        if (! in_array($method, self::ALLOWED_METHODS, true)) {
            throw new PaymentException("Metode pembayaran '{$method}' tidak didukung.");
        }

        if ($method === 'cod' && ! $order->has_physical_items) {
            throw new PaymentException('Metode pembayaran COD hanya tersedia untuk produk fisik.');
        }

        $noteMap = [
            'bank_transfer' => 'Simulasi Transfer Bank (Menunggu Konfirmasi)',
            'e_wallet' => 'Simulasi E-Wallet (Menunggu Konfirmasi)',
            'cod' => 'Simulasi Bayar di Tempat / COD (Bayar saat kurir tiba)',
        ];

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_code' => $this->generatePaymentCode(),
            'method' => $method,
            'status' => 'pending',
            'amount' => $order->total_amount,
            'simulation_note' => $noteMap[$method],
            'paid_at' => null,
        ]);

        if ($autoConfirmPaid && $method !== 'cod') {
            return $this->updatePaymentStatus(
                $payment,
                'paid',
                'Simulasi pembayaran berhasil dikonfirmasi secara instan.'
            );
        }

        return $payment;
    }

    public function updatePaymentStatus(Payment $payment, string $targetStatus, ?string $note = null): Payment
    {
        if (! in_array($targetStatus, self::ALLOWED_STATUSES, true)) {
            throw new PaymentException("Status pembayaran '{$targetStatus}' tidak valid.");
        }

        if ($payment->status === 'paid' && $targetStatus === 'paid') {
            throw new PaymentException('Pembayaran untuk pesanan ini sudah berstatus Paid.');
        }

        if ($targetStatus === 'refunded' && $payment->status !== 'paid') {
            throw new PaymentException('Refund hanya dapat dilakukan pada pembayaran yang sudah berstatus Paid.');
        }

        return DB::transaction(function () use ($payment, $targetStatus, $note) {
            $payment->loadMissing('order.items.product');
            $order = $payment->order;
            $previousStatus = $payment->status;

            $payment->update([
                'status' => $targetStatus,
                'paid_at' => $targetStatus === 'paid' ? now() : $payment->paid_at,
                'simulation_note' => $note ?? $payment->simulation_note,
            ]);

            if ($targetStatus === 'paid') {
                if ($order->has_physical_items) {
                    $this->orderProcessor->updateOrderStatus($order, 'processing', 'packed');
                } else {
                    // Pesanan khusus produk digital langsung selesai sehingga file siap diunduh
                    $this->orderProcessor->updateOrderStatus($order, 'completed', 'not_required');
                }
            } elseif ($targetStatus === 'failed') {
                $this->orderProcessor->createNotification(
                    $order,
                    'Pembayaran Gagal',
                    "Simulasi pembayaran {$payment->payment_code} untuk pesanan {$order->order_number} gagal. Silakan coba bayar ulang."
                );
            } elseif ($targetStatus === 'refunded' && $previousStatus === 'paid') {
                if ($order->status !== 'cancelled') {
                    // Pembatalan melalui OrderProcessor akan mengembalikan stok produk fisik secara atomik
                    $this->orderProcessor->updateOrderStatus(
                        $order,
                        'cancelled',
                        $order->has_physical_items ? 'pending' : 'not_required'
                    );
                }

                $this->orderProcessor->createNotification(
                    $order,
                    'Dana Dikembalikan (Refunded)',
                    "Pembayaran {$payment->payment_code} untuk pesanan {$order->order_number} telah di-refund."
                );
            }

            return $payment->fresh();
        });
    }

    private function generatePaymentCode(): string
    {
        return 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
