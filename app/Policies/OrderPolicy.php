<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    public function pay(User $user, Order $order): bool
    {
        return ! $user->isAdmin() && $order->user_id === $user->id;
    }

    public function cancel(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    public function downloadDigital(User $user, Order $order): bool
    {
        return ! $user->isAdmin() && $order->user_id === $user->id;
    }

    public function review(User $user, Order $order): bool
    {
        return ! $user->isAdmin() && $order->user_id === $user->id;
    }
}
