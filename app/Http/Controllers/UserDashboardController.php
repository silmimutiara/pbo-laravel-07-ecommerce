<?php

namespace App\Http\Controllers;

use App\Helpers\CurrencyHelper;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $ordersQuery = $user->orders();
        $totalOrders = (clone $ordersQuery)->count();
        $pendingOrders = (clone $ordersQuery)->where('status', 'pending_payment')->count();
        $processingOrders = (clone $ordersQuery)->whereIn('status', ['processing', 'shipped'])->count();
        $completedOrders = (clone $ordersQuery)->where('status', 'completed')->count();
        $totalSpent = (clone $ordersQuery)->whereHas('payment', fn ($q) => $q->where('status', 'paid'))->sum('total_amount');

        $recentOrders = $user->orders()
            ->with(['items', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        $notifications = $user->orderNotifications()
            ->latest()
            ->take(5)
            ->get();

        $addressesCount = $user->addresses()->count();
        $cartItemsCount = $user->cart ? $user->cart->items()->sum('quantity') : 0;

        return view('user.dashboard', [
            'user' => $user,
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'processingOrders' => $processingOrders,
            'completedOrders' => $completedOrders,
            'formattedTotalSpent' => CurrencyHelper::formatRupiah($totalSpent),
            'recentOrders' => $recentOrders,
            'notifications' => $notifications,
            'addressesCount' => $addressesCount,
            'cartItemsCount' => $cartItemsCount,
        ]);
    }
}
