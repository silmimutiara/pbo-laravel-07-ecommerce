<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Exceptions\PaymentException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderNotification;
use App\Services\OrderProcessor;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderProcessor $orderProcessor,
        private readonly PaymentService $paymentService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $orders = $user->orders()
            ->with(['items', 'payment'])
            ->latest()
            ->paginate(10);

        $notifications = $user->orderNotifications()
            ->with('order')
            ->latest()
            ->take(8)
            ->get();

        return view('orders.index', compact('orders', 'notifications'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['items.product', 'payment', 'reviews', 'notifications' => fn ($q) => $q->latest()]);

        $reviewedProductIds = $order->reviews->pluck('product_id')->all();

        return view('orders.show', compact('order', 'reviewedProductIds'));
    }

    public function simulatePayment(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('pay', $order);

        $validated = $request->validate([
            'action' => ['required', 'in:paid,failed'],
        ]);

        if (! $order->payment) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        if ($order->status === 'cancelled') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat dibayar.');
        }

        try {
            $status = $validated['action'];
            $note = $status === 'paid'
                ? 'Simulasi pembayaran berhasil dikonfirmasi oleh pembeli.'
                : 'Simulasi pembayaran gagal (diuji oleh pembeli).';

            $this->paymentService->updatePaymentStatus($order->payment, $status, $note);

            $msg = $status === 'paid'
                ? 'Simulasi pembayaran berhasil! Pesanan Anda segera diproses.'
                : 'Simulasi pembayaran tercatat gagal. Anda dapat mencoba bayar ulang.';

            return redirect()->route('orders.show', $order)->with(
                $status === 'paid' ? 'success' : 'error',
                $msg
            );
        } catch (PaymentException|CheckoutException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Order $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        if ($order->status !== 'pending_payment') {
            return back()->with('error', 'Hanya pesanan yang masih menunggu pembayaran yang dapat dibatalkan oleh pembeli.');
        }

        try {
            $this->orderProcessor->updateOrderStatus($order, 'cancelled');

            return redirect()->route('orders.show', $order)
                ->with('success', "Pesanan {$order->order_number} berhasil dibatalkan dan stok produk fisik telah dikembalikan.");
        } catch (CheckoutException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function confirmReceived(Order $order): RedirectResponse
    {
        Gate::authorize('view', $order);

        if ($order->status !== 'shipped') {
            return back()->with('error', 'Hanya pesanan berstatus Dikirim yang dapat dikonfirmasi selesai.');
        }

        $this->orderProcessor->updateOrderStatus($order, 'completed', 'delivered');

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan dikonfirmasi telah diterima dan berstatus Selesai. Sekarang Anda dapat memberikan ulasan!');
    }

    public function downloadDigital(Order $order, OrderItem $orderItem): StreamedResponse|RedirectResponse
    {
        Gate::authorize('downloadDigital', $order);

        if ($orderItem->order_id !== $order->id || $orderItem->product_type !== 'digital') {
            abort(404);
        }

        $order->loadMissing('payment');
        $orderItem->loadMissing('product');

        if (! $order->payment || $order->payment->status !== 'paid') {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Produk digital hanya dapat diunduh setelah pembayaran berstatus Paid.');
        }

        $product = $orderItem->product;
        if (! $product || empty($product->digital_file_path) || ! Storage::exists($product->digital_file_path)) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'File digital untuk produk ini tidak ditemukan di server.');
        }

        $orderItem->increment('download_count');

        return Storage::download(
            $product->digital_file_path,
            $product->digital_file_name ?: basename($product->digital_file_path)
        );
    }

    public function markNotificationRead(Request $request, OrderNotification $notification): RedirectResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            abort(403);
        }

        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->orderNotifications()->where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', 'Seluruh notifikasi ditandai sudah dibaca.');
    }
}
