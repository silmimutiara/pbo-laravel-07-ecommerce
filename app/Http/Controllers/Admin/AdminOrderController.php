<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\CheckoutException;
use App\Exceptions\PaymentException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Admin\AdminOrderService;
use App\Services\OrderProcessor;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function __construct(
        private readonly AdminOrderService $adminOrderService,
        private readonly OrderProcessor $orderProcessor,
        private readonly PaymentService $paymentService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'status', 'payment_status', 'type']);
        $orders = $this->adminOrderService->listOrders($filters, 12);

        return view('admin.orders.index', compact('orders', 'filters'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'address', 'items.product', 'payment', 'notifications' => fn ($q) => $q->latest()]);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending_payment,processing,shipped,completed,cancelled'],
            'shipping_status' => ['nullable', 'in:not_required,pending,packed,shipped,delivered'],
            'tracking_number' => ['nullable', 'string', 'max:80'],
        ]);

        try {
            $this->orderProcessor->updateOrderStatus(
                $order,
                $validated['status'],
                $validated['shipping_status'] ?? null,
                $validated['tracking_number'] ?? null
            );

            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Status pesanan dan pengiriman berhasil diperbarui.');
        } catch (CheckoutException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updatePayment(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:pending,paid,failed,refunded'],
            'simulation_note' => ['nullable', 'string', 'max:255'],
        ]);

        if (! $order->payment) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        try {
            $this->paymentService->updatePaymentStatus(
                $order->payment,
                $validated['payment_status'],
                $validated['simulation_note'] ?? null
            );

            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Status pembayaran berhasil diperbarui.');
        } catch (PaymentException|CheckoutException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
