<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(
        protected CartService $cartService
    ) {}

    public function createOrder(?User $user, string $sessionId, array $data): Order
    {
        return DB::transaction(function () use ($user, $sessionId, $data) {
            $cart = $this->cartService->getCart($user, $sessionId);
            $cartItems = $cart->items()->with('product')->get();
            
            if ($cartItems->isEmpty()) {
                throw new \Exception("Cart is empty.");
            }

            // Auto-create or find user by email for guest checkout
            if (!$user && isset($data['email'])) {
                $user = User::where('email', $data['email'])->first();
                
                if (!$user) {
                    $user = User::create([
                        'name' => $data['recipient_name'],
                        'email' => $data['email'],
                        'password' => bcrypt(\Illuminate\Support\Str::random(16)),
                        'role' => 'customer',
                    ]);
                }
            }

            // For authenticated users (or newly created), we might still want to save to address book here,
            // but for simplicity and since we save address to order anyway, we can skip it or keep it optional.
            if ($user) {
                Address::create([
                    'user_id' => $user->id,
                    'recipient_name' => $data['recipient_name'],
                    'phone' => $data['phone'],
                    'province' => $data['province_name'],
                    'city' => $data['city_name'],
                    'district' => $data['district'] ?? '', 
                    'postal_code' => $data['postal_code'],
                    'address' => $data['address'],
                ]);
            }

            $subtotal = (float) $this->cartService->getCartTotals($user, $sessionId);
            $shippingCost = (float) $data['shipping_cost'];
            $grandTotal = $subtotal + $shippingCost;

            $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            $order = Order::create([
                'user_id' => $user ? $user->id : null,
                'email' => $data['email'] ?? ($user ? $user->email : null),
                'invoice_number' => $invoiceNumber,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'grand_total' => $grandTotal,
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'courier' => $data['courier'],
                'service' => $data['shipping_service'],
                'recipient_name' => $data['recipient_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'province_name' => $data['province_name'],
                'city_name' => $data['city_name'],
                'postal_code' => $data['postal_code'],
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->subtotal,
                    'size' => $item->size,
                    'color' => $item->color,
                    'buyer_note' => $data['notes'][$item->id] ?? $item->buyer_note,
                ]);

                // Reduce stock
                $product = $item->product;
                $variant = null;

                if ($item->size || $item->color) {
                    $variantQuery = $product->variants();
                    if ($item->size) $variantQuery->where('size', $item->size);
                    if ($item->color) $variantQuery->where('color', $item->color);
                    $variant = $variantQuery->first();
                }

                if ($variant) {
                    if ($variant->stock >= $item->quantity) {
                        $variant->decrement('stock', $item->quantity);
                    } else {
                        throw new \Exception("Variant {$variant->getLabel()} for {$product->name} is out of stock.");
                    }
                } else {
                    if ($product->stock >= $item->quantity) {
                        $product->decrement('stock', $item->quantity);
                    } else {
                        throw new \Exception("Product {$product->name} is out of stock.");
                    }
                }
            }

            // Clear Cart
            $cart->items()->delete();

            return $order;
        });
    }
}
