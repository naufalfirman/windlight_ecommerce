<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    protected string $baseUrl;
    protected string $apiKey;
    protected bool $isKomerce;

    public function __construct()
    {
        $this->baseUrl = config('services.rajaongkir.base_url');
        $this->apiKey = config('services.rajaongkir.api_key');
        
        // Auto-detect if user is using Komerce's RajaOngkir API
        $this->isKomerce = str_contains($this->baseUrl, 'komerce.id');
        
        // Fix base URL if user accidentally copy-pasted the full province endpoint from docs
        if ($this->isKomerce) {
            $this->baseUrl = 'https://rajaongkir.komerce.id/api/v1';
        }
    }

    public function getProvinces(): array
    {
        if (empty($this->apiKey) || $this->apiKey === 'your_rajaongkir_api_key') {
            return $this->getMockProvinces();
        }

        try {
            $endpoint = $this->isKomerce ? "{$this->baseUrl}/destination/province" : "{$this->baseUrl}/province";
            
            $response = Http::withHeaders([
                'key' => $this->apiKey,
            ])->get($endpoint);

            if ($response->successful()) {
                if ($this->isKomerce) {
                    $data = $response->json('data') ?? [];
                    return array_map(fn($item) => [
                        'province_id' => (string) $item['id'],
                        'province' => $item['name']
                    ], $data);
                }
                
                return $response->json('rajaongkir.results') ?? [];
            }
            
            Log::error('RajaOngkir getProvinces failed', ['response' => $response->json()]);
        } catch (\Exception $e) {
            Log::error('RajaOngkir getProvinces error: ' . $e->getMessage());
        }

        return $this->getMockProvinces();
    }

    public function getCities(int $provinceId): array
    {
        if (empty($this->apiKey) || $this->apiKey === 'your_rajaongkir_api_key') {
            return $this->getMockCities($provinceId);
        }

        try {
            $endpoint = $this->isKomerce ? "{$this->baseUrl}/destination/city/{$provinceId}" : "{$this->baseUrl}/city";
            $query = $this->isKomerce ? [] : ['province' => $provinceId];

            $response = Http::withHeaders([
                'key' => $this->apiKey,
            ])->get($endpoint, $query);

            if ($response->successful()) {
                if ($this->isKomerce) {
                    $data = $response->json('data') ?? [];
                    return array_map(fn($item) => [
                        'city_id' => (string) $item['id'],
                        'province_id' => (string) $provinceId,
                        'type' => 'Kota/Kab',
                        'city_name' => $item['name']
                    ], $data);
                }

                return $response->json('rajaongkir.results') ?? [];
            }

            Log::error('RajaOngkir getCities failed', ['response' => $response->json()]);
        } catch (\Exception $e) {
            Log::error('RajaOngkir getCities error: ' . $e->getMessage());
        }

        return $this->getMockCities($provinceId);
    }

    public function getCost(int $origin, int $destination, int $weight, string $courier): array
    {
        if (empty($this->apiKey) || $this->apiKey === 'your_rajaongkir_api_key') {
            return $this->getMockCost($destination, $weight, $courier);
        }

        try {
            if ($this->isKomerce) {
                // Komerce API uses Form Data (x-www-form-urlencoded) and different endpoint
                $response = Http::asForm()->withHeaders([
                    'key' => $this->apiKey,
                ])->post("{$this->baseUrl}/calculate/domestic-cost", [
                    'origin' => $origin,
                    'originType' => 'city',
                    'destination' => $destination,
                    'destinationType' => 'city',
                    'weight' => $weight,
                    'courier' => $courier,
                ]);
            } else {
                // Standard RajaOngkir API
                $response = Http::withHeaders([
                    'key' => $this->apiKey,
                ])->post("{$this->baseUrl}/cost", [
                    'origin' => $origin,
                    'destination' => $destination,
                    'weight' => $weight,
                    'courier' => $courier,
                ]);
            }

            if ($response->successful()) {
                if ($this->isKomerce) {
                    $data = $response->json('data') ?? [];
                    $costs = array_map(fn($item) => [
                        'service' => $item['service'],
                        'description' => $item['description'],
                        'cost' => [
                            [
                                'value' => (int) $item['cost'],
                                'etd' => $item['etd'],
                                'note' => ''
                            ]
                        ]
                    ], $data);

                    return empty($costs) ? [] : [
                        [
                            'code' => $courier,
                            'name' => $data[0]['name'] ?? strtoupper($courier),
                            'costs' => $costs
                        ]
                    ];
                }

                return $response->json('rajaongkir.results') ?? [];
            }

            Log::error('RajaOngkir getCost failed', ['response' => $response->json()]);
        } catch (\Exception $e) {
            Log::error('RajaOngkir getCost error: ' . $e->getMessage());
        }

        return $this->getMockCost($destination, $weight, $courier);
    }

    private function getMockProvinces(): array
    {
        return [
            ['province_id' => '6', 'province' => 'DKI Jakarta'],
            ['province_id' => '9', 'province' => 'Jawa Barat'],
            ['province_id' => '10', 'province' => 'Jawa Tengah'],
            ['province_id' => '11', 'province' => 'Jawa Timur'],
            ['province_id' => '5', 'province' => 'DI Yogyakarta'],
            ['province_id' => '3', 'province' => 'Banten'],
        ];
    }

    private function getMockCities(int $provinceId): array
    {
        $mockData = [
            6 => [
                ['city_id' => '151', 'province_id' => '6', 'type' => 'Kota', 'city_name' => 'Jakarta Barat'],
                ['city_id' => '152', 'province_id' => '6', 'type' => 'Kota', 'city_name' => 'Jakarta Pusat'],
                ['city_id' => '153', 'province_id' => '6', 'type' => 'Kota', 'city_name' => 'Jakarta Selatan'],
                ['city_id' => '154', 'province_id' => '6', 'type' => 'Kota', 'city_name' => 'Jakarta Timur'],
                ['city_id' => '155', 'province_id' => '6', 'type' => 'Kota', 'city_name' => 'Jakarta Utara'],
            ],
            9 => [
                ['city_id' => '22', 'province_id' => '9', 'type' => 'Kota', 'city_name' => 'Bandung'],
                ['city_id' => '54', 'province_id' => '9', 'type' => 'Kota', 'city_name' => 'Bekasi'],
                ['city_id' => '78', 'province_id' => '9', 'type' => 'Kota', 'city_name' => 'Bogor'],
                ['city_id' => '115', 'province_id' => '9', 'type' => 'Kota', 'city_name' => 'Depok'],
            ],
            10 => [
                ['city_id' => '398', 'province_id' => '10', 'type' => 'Kota', 'city_name' => 'Semarang'],
                ['city_id' => '445', 'province_id' => '10', 'type' => 'Kota', 'city_name' => 'Surakarta (Solo)'],
            ],
            11 => [
                ['city_id' => '444', 'province_id' => '11', 'type' => 'Kota', 'city_name' => 'Surabaya'],
                ['city_id' => '256', 'province_id' => '11', 'type' => 'Kota', 'city_name' => 'Malang'],
            ],
            5 => [
                ['city_id' => '501', 'province_id' => '5', 'type' => 'Kota', 'city_name' => 'Yogyakarta'],
                ['city_id' => '419', 'province_id' => '5', 'type' => 'Kabupaten', 'city_name' => 'Sleman'],
            ],
            3 => [
                ['city_id' => '455', 'province_id' => '3', 'type' => 'Kota', 'city_name' => 'Tangerang'],
                ['city_id' => '456', 'province_id' => '3', 'type' => 'Kota', 'city_name' => 'Tangerang Selatan'],
            ]
        ];

        return $mockData[$provinceId] ?? [];
    }

    private function getMockCost(int $destination, int $weight, string $courier): array
    {
        $baseCost = 15000;
        $weightMultiplier = ceil($weight / 1000);
        $totalCost = $baseCost * $weightMultiplier;

        $services = [];
        if ($courier === 'jne') {
            $services = [
                ['service' => 'REG', 'description' => 'Layanan Reguler', 'cost' => [['value' => $totalCost, 'etd' => '2-3', 'note' => '']]],
                ['service' => 'YES', 'description' => 'Yakin Esok Sampai', 'cost' => [['value' => $totalCost + 10000, 'etd' => '1-1', 'note' => '']]],
            ];
        } elseif ($courier === 'tiki') {
             $services = [
                ['service' => 'REG', 'description' => 'Reguler Service', 'cost' => [['value' => $totalCost - 2000, 'etd' => '2-4', 'note' => '']]],
                ['service' => 'ONS', 'description' => 'Over Night Service', 'cost' => [['value' => $totalCost + 8000, 'etd' => '1-2', 'note' => '']]],
            ];
        } elseif ($courier === 'pos') {
             $services = [
                ['service' => 'Kilat Khusus', 'description' => 'Pos Kilat Khusus', 'cost' => [['value' => $totalCost - 4000, 'etd' => '2-5', 'note' => '']]],
            ];
        }

        return [
            [
                'code' => $courier,
                'name' => strtoupper($courier),
                'costs' => $services
            ]
        ];
    }
}
