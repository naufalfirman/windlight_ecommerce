<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderService
{
    public function getPaginated(int $perPage = 10, ?string $search = null, ?string $status = null): LengthAwarePaginator
    {
        return Order::query()
            ->with('user')
            ->when($search, fn ($q) => $q->where('invoice_number', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")))
            ->when($status, fn ($q) => $q->where('order_status', $status))
            ->latest()
            ->paginate($perPage);
    }

    public function findWithRelations(Order $order): Order
    {
        return $order->load(['user', 'items.product.images']);
    }

    public function updateStatus(Order $order, string $orderStatus): Order
    {
        $order->update(['order_status' => $orderStatus]);

        return $order;
    }

    public function updatePaymentStatus(Order $order, string $paymentStatus): Order
    {
        $order->update(['payment_status' => $paymentStatus]);

        return $order;
    }
}
