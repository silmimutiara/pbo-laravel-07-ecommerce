<?php

namespace App\Services\Admin;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdminOrderService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function listOrders(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = Order::query()->with(['user', 'payment', 'items']);

        if (! empty($filters['q'])) {
            $term = trim((string) $filters['q']);
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', "%{$term}%")
                    ->orWhereHas('user', function ($u) use ($term) {
                        $u->where('name', 'like', "%{$term}%")
                            ->orWhere('email', 'like', "%{$term}%");
                    });
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['payment_status'])) {
            $paymentStatus = (string) $filters['payment_status'];
            $query->whereHas('payment', fn ($p) => $p->where('status', $paymentStatus));
        }

        if (! empty($filters['type'])) {
            if ($filters['type'] === 'physical') {
                $query->where('has_physical_items', true);
            } elseif ($filters['type'] === 'digital') {
                $query->where('has_digital_items', true);
            }
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }
}
