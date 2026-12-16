<?php

namespace App\Providers;

use App\Interfaces\CheckoutInterface;
use App\Models\Order;
use App\Policies\OrderPolicy;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CheckoutInterface::class, CheckoutService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Gate::policy(Order::class, OrderPolicy::class);

        View::composer('layouts.app', function ($view): void {
            $user = Auth::user();
            $cartCount = $user ? app(CartService::class)->getTotalQuantity($user) : 0;
            $unreadNotificationsCount = ($user && ! $user->isAdmin())
                ? $user->orderNotifications()->where('is_read', false)->count()
                : 0;

            $view->with([
                'navbarCartCount' => $cartCount,
                'navbarUnreadNotifications' => $unreadNotificationsCount,
            ]);
        });
    }
}
