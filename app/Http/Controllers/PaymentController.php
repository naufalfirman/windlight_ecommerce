<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(protected WhatsAppService $whatsApp) {}

    public function notification(Request $request)
    {
        $payload = $request->getContent();
        $notification = json_decode($payload);

        $validSignatureKey = hash("sha512", $notification->order_id . $notification->status_code . $notification->gross_amount . config('services.midtrans.server_key'));

        if ($notification->signature_key != $validSignatureKey) {
            return response(['message' => 'Invalid signature'], 403);
        }

        $transaction = $notification->transaction_status;
        $type = $notification->payment_type;
        $orderId = $notification->order_id;
        $fraud = $notification->fraud_status;

        $order = Order::where('invoice_number', $orderId)->with('items.product')->first();

        if (!$order) {
            return response(['message' => 'Order not found'], 404);
        }

        $wasPending = $order->payment_status === 'pending';

        if ($transaction == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $order->payment_status = 'pending';
                } else {
                    $order->payment_status = 'paid';
                }
            }
        } elseif ($transaction == 'settlement') {
            $order->payment_status = 'paid';
        } elseif ($transaction == 'pending') {
            $order->payment_status = 'pending';
        } elseif ($transaction == 'deny') {
            $order->payment_status = 'failed';
        } elseif ($transaction == 'expire') {
            $order->payment_status = 'expired';
        } elseif ($transaction == 'cancel') {
            $order->payment_status = 'failed';
        }

        $order->save();

        if ($order->payment_status == 'paid' && $order->order_status == 'pending') {
            $order->order_status = 'processing';
            $order->save();
        }

        // Send WhatsApp receipt only when payment just became paid
        if ($wasPending && $order->payment_status === 'paid') {
            $this->whatsApp->sendReceiptToCustomer($order);
        }

        return response(['message' => 'Success']);
    }
}
