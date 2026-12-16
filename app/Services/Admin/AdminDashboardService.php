<?php

namespace App\Services\Admin;

use App\Helpers\CurrencyHelper;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardService
{
    /**
     * Mengumpulkan seluruh metrik real-time marketplace dan data grafik penjualan dari database.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(): array
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalProducts = Product::count();
        $physicalProducts = Product::where('product_type', 'physical')->count();
        $digitalProducts = Product::where('product_type', 'digital')->count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $totalTransactions = Payment::count();
        $totalRevenue = (float) Payment::where('status', 'paid')->sum('amount');

        $pendingOrders = Order::where('status', 'pending_payment')->count();
        $processingOrders = Order::whereIn('status', ['processing', 'shipped'])->count();
        $completedOrders = Order::where('status', 'completed')->count();

        $recentTransactions = Order::with(['user', 'payment'])
            ->latest()
            ->take(6)
            ->get();

        // Grafik penjualan 14 hari terakhir (database-agnostic: bekerja di MariaDB & SQLite)
        $startDate = now()->subDays(13)->startOfDay();
        $paidPayments = Payment::where('status', 'paid')
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', $startDate)
            ->get(['paid_at', 'amount']);

        $dailyTotals = [];
        for ($i = 13; $i >= 0; $i--) {
            $dateKey = now()->subDays($i)->format('Y-m-d');
            $dailyTotals[$dateKey] = 0.0;
        }

        foreach ($paidPayments as $payment) {
            $dateKey = Carbon::parse($payment->paid_at)->format('Y-m-d');
            if (array_key_exists($dateKey, $dailyTotals)) {
                $dailyTotals[$dateKey] += (float) $payment->amount;
            }
        }

        $chartLabels = [];
        $chartValues = [];
        foreach ($dailyTotals as $dateKey => $sum) {
            $chartLabels[] = Carbon::parse($dateKey)->format('d M');
            $chartValues[] = round($sum, 2);
        }

        return [
            'totalUsers' => $totalUsers,
            'totalProducts' => $totalProducts,
            'physicalProducts' => $physicalProducts,
            'digitalProducts' => $digitalProducts,
            'totalCategories' => $totalCategories,
            'totalOrders' => $totalOrders,
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue,
            'formattedRevenue' => CurrencyHelper::formatRupiah($totalRevenue),
            'pendingOrders' => $pendingOrders,
            'processingOrders' => $processingOrders,
            'completedOrders' => $completedOrders,
            'recentTransactions' => $recentTransactions,
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
        ];
    }
}
