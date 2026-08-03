<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class TrackOrderController extends Controller
{
    public function index(Request $request)
    {
        // If they just completed an order, prefill it
        $invoice = $request->query('invoice');
        $email = $request->query('email');
        $order = null;

        if ($invoice && $email) {
            $order = Order::where('invoice_number', $invoice)
                          ->where('email', $email)
                          ->first();
                          
            if ($order) {
                $order->load(['items.product.images']);
                $snapToken = $order->snap_token;
                return view('storefront.orders.show', compact('order', 'snapToken'));
            }
        }

        return view('storefront.orders.track', compact('invoice', 'email'));
    }

    public function track(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required|string',
            'contact' => 'required|string'
        ]);

        $order = Order::where('invoice_number', $request->invoice_number)
                      ->where(function($query) use ($request) {
                          $query->where('email', $request->contact)
                                ->orWhere('phone', $request->contact);
                      })
                      ->first();

        if (!$order) {
            return back()->with('error', 'Pesanan tidak ditemukan. Periksa kembali Nomor Invoice dan Email/Nomor HP Anda.');
        }

        $order->load(['items.product.images']);
        $snapToken = $order->snap_token;

        // Render the order detail view directly
        return view('storefront.orders.show', compact('order', 'snapToken'));
    }
}
