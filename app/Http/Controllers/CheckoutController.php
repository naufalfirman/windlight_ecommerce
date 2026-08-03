<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\MidtransService;
use App\Services\RajaOngkirService;
use App\Services\WhatsAppService;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected CheckoutService $checkoutService,
        protected MidtransService $midtransService,
        protected RajaOngkirService $rajaOngkirService,
        protected WhatsAppService $whatsApp
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $sessionId = session()->getId();
        $cart = $this->cartService->getCart($user, $sessionId);
        
        if ($cart->items()->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cartItems = $cart->items()->with('product.images')->get();
        $subtotal = $this->cartService->getCartTotals($user, $sessionId);
        $totalWeight = 0; 
        
        foreach ($cartItems as $item) {
            $totalWeight += ($item->product->weight ?? 1000) * $item->quantity;
        }

        $provinces = $this->rajaOngkirService->getProvinces();
        $addresses = $user ? $user->addresses : collect();

        return view('storefront.checkout.index', compact('cartItems', 'subtotal', 'provinces', 'totalWeight', 'addresses'));
    }

    public function getCities(Request $request)
    {
        $provinceId = $request->get('province_id');
        $cities = $this->rajaOngkirService->getCities($provinceId);
        return response()->json($cities);
    }

    public function getCost(Request $request)
    {
        $origin = 153; 
        $destination = $request->get('destination');
        $weight = $request->get('weight', 1000);
        $courier = $request->get('courier');

        if (!$destination || !$courier) {
            return response()->json([]);
        }

        $costs = $this->rajaOngkirService->getCost($origin, $destination, $weight, $courier);
        return response()->json($costs);
    }

    public function process(CheckoutRequest $request)
    {
        try {
            $user = $request->user();
            $sessionId = session()->getId();
            
            // Validate email if guest
            if (!$user) {
                $request->validate(['email' => 'required|email']);
            }

            $order = $this->checkoutService->createOrder($user, $sessionId, $request->all());

            $transactionData = [
                'transaction_details' => [
                    'order_id' => $order->invoice_number,
                    'gross_amount' => (int) $order->grand_total,
                ],
                'customer_details' => [
                    'first_name' => $request->recipient_name,
                    'email' => $request->email ?? ($user ? $user->email : 'guest@example.com'),
                    'phone' => $request->phone,
                ],
            ];

            $snapToken = $this->midtransService->getSnapToken($transactionData);
            
            if ($snapToken) {
                $order->update(['snap_token' => $snapToken]);
            }
            
            return redirect()->route('checkout.success', ['order' => $order->id])->with('snapToken', $snapToken);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function success(Request $request, int $orderId)
    {
        $order = \App\Models\Order::findOrFail($orderId);
        $snapToken = session('snapToken');

        return view('storefront.checkout.success', compact('order', 'snapToken'));
    }

    public function finish(Request $request, int $orderId)
    {
        $order = \App\Models\Order::with('items.product')->findOrFail($orderId);

        $wasAlreadyPaid = $order->payment_status === 'paid';

        // If still pending, verify directly from Midtrans API
        if ($order->payment_status === 'pending') {
            try {
                $isProduction = config('services.midtrans.is_production');
                $serverKey = config('services.midtrans.server_key');
                $baseUrl = $isProduction
                    ? 'https://api.midtrans.com/v2'
                    : 'https://api.sandbox.midtrans.com/v2';

                $auth = base64_encode($serverKey . ':');
                $response = \Illuminate\Support\Facades\Http::withHeaders([
                    'Authorization' => "Basic {$auth}",
                    'Accept' => 'application/json',
                ])->get("{$baseUrl}/{$order->invoice_number}/status");

                if ($response->successful()) {
                    $data = $response->json();
                    $transactionStatus = $data['transaction_status'] ?? null;
                    $fraudStatus = $data['fraud_status'] ?? null;

                    if ($transactionStatus === 'capture' && $fraudStatus === 'accept') {
                        $order->payment_status = 'paid';
                    } elseif ($transactionStatus === 'settlement') {
                        $order->payment_status = 'paid';
                    } elseif ($transactionStatus === 'deny') {
                        $order->payment_status = 'failed';
                    } elseif ($transactionStatus === 'expire') {
                        $order->payment_status = 'expired';
                    } elseif ($transactionStatus === 'cancel') {
                        $order->payment_status = 'failed';
                    }

                    if ($order->payment_status === 'paid' && $order->order_status === 'pending') {
                        $order->order_status = 'processing';
                    }

                    $order->save();

                    // Send WhatsApp receipt if payment just became paid (fallback for local dev / missed webhook)
                    if (!$wasAlreadyPaid && $order->payment_status === 'paid') {
                        $this->whatsApp->sendReceiptToCustomer($order);
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Midtrans status check error: ' . $e->getMessage());
            }
        }

        $order->refresh();

        // Redirect appropriately
        if (auth()->check()) {
            if ($order->payment_status === 'paid') {
                return redirect()->route('orders.show', $order->id)
                    ->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
            }
            return redirect()->route('orders.show', $order->id)
                ->with('info', 'Status pembayaran: ' . $order->payment_status);
        } else {
            // Guest tracking
            return redirect()->route('track.index', ['invoice' => $order->invoice_number, 'email' => $order->email])
                ->with('success', 'Silakan gunakan detail ini untuk melacak pesanan Anda.');
        }
    }

    public function failed(Request $request, int $orderId)
    {
        $order = \App\Models\Order::findOrFail($orderId);
        return view('storefront.checkout.failed', compact('order'));
    }
}
