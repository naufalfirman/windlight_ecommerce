<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key');
        $this->isProduction = config('services.midtrans.is_production');
    }

    protected function getBaseUrl(): string
    {
        return $this->isProduction 
            ? 'https://app.midtrans.com/snap/v1/transactions' 
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function getSnapToken(array $transactionData): ?string
    {
        if (empty($this->serverKey)) {
            return 'dummy-snap-token-' . uniqid();
        }

        try {
            $auth = base64_encode($this->serverKey . ':');
            
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => "Basic {$auth}",
            ])->post($this->getBaseUrl(), $transactionData);

            if ($response->successful()) {
                return $response->json('token');
            }

            Log::error('Midtrans getSnapToken failed', ['response' => $response->json()]);
        } catch (\Exception $e) {
            Log::error('Midtrans getSnapToken error: ' . $e->getMessage());
        }

        return null;
    }
}
