<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('orders:delete-expired')]
#[Description('Delete pending orders older than 3 hours and restore variant stock')]
class DeleteExpiredPendingOrders extends Command
{
    public function handle()
    {
        $expiredOrders = Order::where('payment_status', 'pending')
            ->where('created_at', '<', now()->subHours(3))
            ->with('items.product')
            ->get();

        $count = 0;

        foreach ($expiredOrders as $order) {
            foreach ($order->items as $item) {
                // Restore stock
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $order->delete();
            $count++;
        }

        $this->info("Deleted {$count} expired pending orders.");
        return Command::SUCCESS;
    }
}
