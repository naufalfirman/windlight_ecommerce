<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Elektronik
            [
                'category' => 'elektronik',
                'items' => [
                    [
                        'name' => 'Headphone Bluetooth Pro X1',
                        'description' => 'Headphone wireless dengan kualitas suara premium, noise cancelling aktif, dan baterai tahan hingga 30 jam. Cocok untuk bekerja, gaming, maupun menikmati musik.',
                        'price' => 459000,
                        'stock' => 50,
                        'weight' => 350,
                    ],
                    [
                        'name' => 'Smartwatch Seri 5 Ultra',
                        'description' => 'Jam tangan pintar dengan layar AMOLED 1.8 inci, monitor detak jantung, SpO2, GPS, dan tahan air hingga 50 meter. Baterai bertahan 7 hari.',
                        'price' => 789000,
                        'stock' => 30,
                        'weight' => 120,
                    ],
                    [
                        'name' => 'USB Hub 7-in-1 Type-C',
                        'description' => 'Hub USB multi-port dengan USB-A 3.0 x3, HDMI 4K, SD Card Reader, dan PD Charging 100W. Kompak dan portable.',
                        'price' => 215000,
                        'stock' => 80,
                        'weight' => 100,
                    ],
                ],
            ],
            // Fashion
            [
                'category' => 'fashion',
                'items' => [
                    [
                        'name' => 'Kaos Oversize Premium Cotton',
                        'description' => 'Kaos oversize bahan cotton combed 30s yang halus dan adem. Tersedia dalam berbagai warna netral yang stylish untuk aktivitas sehari-hari.',
                        'price' => 129000,
                        'stock' => 150,
                        'weight' => 200,
                    ],
                    [
                        'name' => 'Celana Cargo Tactical',
                        'description' => 'Celana cargo dengan banyak kantong fungsional, bahan ripstop anti-air, dan desain yang cocok untuk outdoor maupun casual.',
                        'price' => 285000,
                        'stock' => 60,
                        'weight' => 400,
                    ],
                    [
                        'name' => 'Topi Baseball Bordir',
                        'description' => 'Topi baseball premium dengan bordir logo minimalis. Bahan twill tebal, snapback adjustable, tersedia warna hitam, putih, dan navy.',
                        'price' => 89000,
                        'stock' => 200,
                        'weight' => 150,
                    ],
                ],
            ],
            // Makanan & Minuman
            [
                'category' => 'makanan-minuman',
                'items' => [
                    [
                        'name' => 'Kopi Arabika Gayo Single Origin 250g',
                        'description' => 'Kopi arabika pilihan dari dataran tinggi Gayo, Aceh. Proses natural dengan profil rasa fruity, chocolaty, dan aroma yang kuat. Roast level: medium.',
                        'price' => 95000,
                        'stock' => 100,
                        'weight' => 300,
                    ],
                    [
                        'name' => 'Cokelat Dark Chocolate 72% Cocoa',
                        'description' => 'Dark chocolate premium dengan kandungan 72% cocoa asli Indonesia. Tanpa pemanis buatan, kaya antioksidan, cocok untuk camilan sehat.',
                        'price' => 45000,
                        'stock' => 200,
                        'weight' => 120,
                    ],
                ],
            ],
            // Kesehatan & Kecantikan
            [
                'category' => 'kesehatan-kecantikan',
                'items' => [
                    [
                        'name' => 'Serum Vitamin C 20% Brightening',
                        'description' => 'Serum wajah dengan kandungan vitamin C 20%, niacinamide 5%, dan hyaluronic acid. Mencerahkan kulit, samarkan noda hitam, dan menjaga kelembaban kulit.',
                        'price' => 125000,
                        'stock' => 75,
                        'weight' => 80,
                    ],
                    [
                        'name' => 'Sunscreen SPF 50+ PA++++ 50ml',
                        'description' => 'Tabir surya ringan berbentuk gel dengan SPF 50+ dan PA++++. Tidak meninggalkan white cast, cocok untuk semua jenis kulit termasuk kulit berminyak.',
                        'price' => 85000,
                        'stock' => 120,
                        'weight' => 100,
                    ],
                ],
            ],
            // Perlengkapan Rumah
            [
                'category' => 'perlengkapan-rumah',
                'items' => [
                    [
                        'name' => 'Lampu LED Smart RGB 12W',
                        'description' => 'Lampu LED pintar dengan 16 juta pilihan warna, bisa dikendalikan via aplikasi atau suara (Alexa/Google). Hemat energi hingga 80% dibanding lampu biasa.',
                        'price' => 75000,
                        'stock' => 180,
                        'weight' => 120,
                    ],
                    [
                        'name' => 'Talenan Kayu Solid Bamboo 30x20cm',
                        'description' => 'Talenan dari kayu bambu solid berkualitas premium. Anti-bakteri alami, ramah lingkungan, dan tahan lama. Cocok untuk dapur modern.',
                        'price' => 65000,
                        'stock' => 90,
                        'weight' => 500,
                    ],
                ],
            ],
        ];

        foreach ($products as $group) {
            $category = Category::where('slug', $group['category'])->first();
            if (!$category) continue;

            foreach ($group['items'] as $item) {
                $slug = Str::slug($item['name']);

                $product = Product::create([
                    'category_id' => $category->id,
                    'name'        => $item['name'],
                    'slug'        => $slug,
                    'description' => $item['description'],
                    'price'       => $item['price'],
                    'stock'       => $item['stock'],
                    'weight'      => $item['weight'],
                    'status'      => true,
                ]);

                // Create a placeholder product image record using a picsum URL stored as path
                // We'll store an external URL pattern as the image path
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => 'products/placeholder-' . $product->id . '.jpg',
                ]);
            }
        }
    }
}
