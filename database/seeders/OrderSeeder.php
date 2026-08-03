<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@windlight.com')->first();
        $products = Product::take(5)->get();

        if (!$customer || $products->isEmpty()) {
            return;
        }

        $orders = [
            [
                'invoice_number' => 'INV-' . date('Ymd') . '-0001',
                'payment_status' => 'paid',
                'order_status'   => 'completed',
                'courier'        => 'jne',
                'service'        => 'REG',
                'tracking_number'=> 'JNE1234567890ID',
                'shipping_cost'  => 15000,
                'items' => [
                    ['product_index' => 0, 'qty' => 1],
                    ['product_index' => 1, 'qty' => 2],
                ],
            ],
            [
                'invoice_number' => 'INV-' . date('Ymd') . '-0002',
                'payment_status' => 'paid',
                'order_status'   => 'shipped',
                'courier'        => 'jnt',
                'service'        => 'EZ',
                'tracking_number'=> 'JNT9876543210',
                'shipping_cost'  => 12000,
                'items' => [
                    ['product_index' => 2, 'qty' => 1],
                ],
            ],
            [
                'invoice_number' => 'INV-' . date('Ymd') . '-0003',
                'payment_status' => 'paid',
                'order_status'   => 'processing',
                'courier'        => 'sicepat',
                'service'        => 'BEST',
                'tracking_number'=> null,
                'shipping_cost'  => 10000,
                'items' => [
                    ['product_index' => 3, 'qty' => 3],
                    ['product_index' => 4, 'qty' => 1],
                ],
            ],
            [
                'invoice_number' => 'INV-' . date('Ymd') . '-0004',
                'payment_status' => 'pending',
                'order_status'   => 'pending',
                'courier'        => 'pos',
                'service'        => 'Pos Reguler',
                'tracking_number'=> null,
                'shipping_cost'  => 8000,
                'items' => [
                    ['product_index' => 0, 'qty' => 2],
                ],
            ],
        ];

        foreach ($orders as $orderData) {
            $subtotal = 0;

            // Calculate subtotal from items first
            foreach ($orderData['items'] as $itemData) {
                $product  = $products->get($itemData['product_index']);
                if (!$product) continue;
                $subtotal += $product->price * $itemData['qty'];
            }

            $grandTotal = $subtotal + $orderData['shipping_cost'];

            $order = Order::create([
                'user_id'        => $customer->id,
                'invoice_number' => $orderData['invoice_number'],
                'subtotal'       => $subtotal,
                'shipping_cost'  => $orderData['shipping_cost'],
                'grand_total'    => $grandTotal,
                'payment_status' => $orderData['payment_status'],
                'order_status'   => $orderData['order_status'],
                'courier'        => $orderData['courier'],
                'service'        => $orderData['service'],
                'tracking_number'=> $orderData['tracking_number'],
            ]);

            foreach ($orderData['items'] as $itemData) {
                $product = $products->get($itemData['product_index']);
                if (!$product) continue;

                $itemSubtotal = $product->price * $itemData['qty'];

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'price'      => $product->price,
                    'quantity'   => $itemData['qty'],
                    'subtotal'   => $itemSubtotal,
                ]);
            }
        }
    }
}
