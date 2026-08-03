<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $apiKey;
    protected string $storeName;

    public function __construct()
    {
        $this->apiKey    = config('services.fonnte.api_key', '');
        $this->storeName = config('services.fonnte.store_name', 'Windlight Store');
    }

    /**
     * Send shipping notification with tracking number to customer.
     */
    public function sendShippedNotification(Order $order): bool
    {
        if (empty($this->apiKey)) {
            Log::warning('WhatsApp: FONNTE_API_KEY is not configured.');
            return false;
        }

        $phone = $this->formatPhoneNumber($order->phone);

        if (!$phone) {
            Log::warning("WhatsApp: Invalid phone number for order #{$order->invoice_number}.");
            return false;
        }

        $message = $this->buildShippedMessage($order);

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
            ])->post('https://api.fonnte.com/send', [
                'target'      => $phone,
                'message'     => $message,
                'countryCode' => '62',
            ]);

            if ($response->successful()) {
                Log::info("WhatsApp shipped notification sent for order #{$order->invoice_number} to {$phone}");
                return true;
            }

            Log::error("WhatsApp: Failed to send shipped notification. Response: " . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error("WhatsApp: Exception while sending shipped notification: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Build the shipped notification message text.
     */
    protected function buildShippedMessage(Order $order): string
    {
        $storeName      = $this->storeName;
        $courier        = strtoupper($order->courier ?? '') . ' ' . ($order->service ?? '');
        $trackingNumber = $order->tracking_number ?? '-';
        $recipientName  = strtoupper($order->recipient_name ?? '');

        return
"╔══════════════════════════╗\n" .
"🚚 *PESANAN DIKIRIM!*\n" .
"*{$storeName}*\n" .
"╚══════════════════════════╝\n\n" .
"Halo *{$recipientName}*,\n" .
"Pesanan Anda dengan No. Invoice *{$order->invoice_number}* telah diserahkan ke kurir dan sedang dalam perjalanan.\n\n" .
"🚚 *Kurir:* {$courier}\n" .
"📦 *No. Resi:* *{$trackingNumber}*\n\n" .
"Anda dapat melacak posisi paket menggunakan nomor resi di atas melalui aplikasi / website ekspedisi terkait.\n\n" .
"Terima kasih telah berbelanja di *{$storeName}*! 🙏";
    }

    /**
     * Send a payment receipt to the customer's WhatsApp number.
     */
    public function sendReceiptToCustomer(Order $order): bool
    {
        if (empty($this->apiKey)) {
            Log::warning('WhatsApp: FONNTE_API_KEY is not configured.');
            return false;
        }

        $phone = $this->formatPhoneNumber($order->phone);

        if (!$phone) {
            Log::warning("WhatsApp: Invalid phone number for order #{$order->invoice_number}.");
            return false;
        }

        $message = $this->buildReceiptMessage($order);

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
            ])->post('https://api.fonnte.com/send', [
                'target'      => $phone,
                'message'     => $message,
                'countryCode' => '62',
            ]);

            if ($response->successful()) {
                Log::info("WhatsApp receipt sent for order #{$order->invoice_number} to {$phone}");
                return true;
            }

            Log::error("WhatsApp: Failed to send receipt. Response: " . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error("WhatsApp: Exception while sending receipt: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Build the receipt message text.
     */
    protected function buildReceiptMessage(Order $order): string
    {
        $storeName = $this->storeName;
        $date      = $order->created_at->setTimezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';

        $itemLines = '';
        foreach ($order->items as $item) {
            $productName = $item->product?->name ?? 'Produk';
            $variant     = collect([$item->size, $item->color])->filter()->join(' / ');
            $variantText = $variant ? " ({$variant})" : '';
            $subtotal    = number_format($item->subtotal, 0, ',', '.');
            $price       = number_format($item->price, 0, ',', '.');
            $itemLines  .= "• {$productName}{$variantText}\n";
            $itemLines  .= "  Rp {$price} x {$item->quantity} = *Rp {$subtotal}*\n";
        }

        $subtotalFormatted   = number_format($order->subtotal, 0, ',', '.');
        $shippingFormatted   = number_format($order->shipping_cost, 0, ',', '.');
        $grandTotalFormatted = number_format($order->grand_total, 0, ',', '.');
        $courier             = strtoupper($order->courier ?? '') . ' ' . ($order->service ?? '');
        $address             = "{$order->address}, {$order->city_name}, {$order->province_name} {$order->postal_code}";
        $recipientName  = strtoupper($order->recipient_name ?? '');

        return
"╔══════════════════════════╗\n" .
"✅ *PEMBAYARAN BERHASIL!*\n" .
"*{$storeName} - STRUK PEMBAYARAN*\n" .
"╚══════════════════════════╝\n\n" .
"📋 *No. Invoice:* {$order->invoice_number}\n" .
"📅 *Tanggal:* {$date}\n\n" .
"👤 *Penerima:* {$recipientName}\n" .
"📞 *No. Telepon:* {$order->phone}\n" .
"📍 *Alamat:* {$address}\n" .
"🚚 *Kurir:* {$courier}\n\n" .
"────────────────────────────\n" .
"🛍️ *Detail Pesanan:*\n" .
$itemLines .
"────────────────────────────\n" .
"📦 Subtotal: Rp {$subtotalFormatted}\n" .
"🚚 Ongkir: Rp {$shippingFormatted}\n" .
"💰 *TOTAL BAYAR: Rp {$grandTotalFormatted}*\n" .
"────────────────────────────\n" .
"Status: ✅ *LUNAS*\n\n" .
"Pesanan Anda sedang diproses. Kami akan mengirimkan nomor resi setelah barang dikirim.\n\n" .
"Terima kasih sudah berbelanja di *{$storeName}*! 🙏";
    }

    /**
     * Normalize phone number to international format (628xxx).
     */
    protected function formatPhoneNumber(?string $phone): ?string
    {
        if (!$phone) return null;

        $phone = preg_replace('/\D/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        if (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }

        if (strlen($phone) < 10) return null;

        return $phone;
    }
}