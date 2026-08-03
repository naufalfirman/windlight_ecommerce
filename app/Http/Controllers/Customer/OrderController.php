<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the customer's orders.
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items.product.images'])
            ->latest()
            ->paginate(10);

        return view('storefront.orders.index', compact('orders'));
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        // Ensure the order belongs to the authenticated user
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $order->load(['items.product.images']);
        
        $snapToken = null;
        if ($order->payment_status === 'pending') {
            // Re-generate snap token if it doesn't exist?
            // Actually, the snap_token is saved in the database in the previous implementation.
            $snapToken = $order->snap_token;
        }

        return view('storefront.orders.show', compact('order', 'snapToken'));
    }
}
