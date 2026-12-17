<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Endeisme',
                'email' => 'admin@endeisme.local',
                'password' => 'Endeisme123!',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $kasir = User::updateOrCreate(
            ['username' => 'kasir'],
            [
                'name' => 'Kasir Endeisme',
                'email' => 'kasir@endeisme.local',
                'password' => 'Endeisme123!',
                'role' => 'kasir',
                'is_active' => true,
            ]
        );

        $tenun = Category::updateOrCreate(
            ['slug' => 'kain-tenun-ende'],
            [
                'name' => 'Kain Tenun Ende',
                'description' => 'Tenun ikat tradisional khas Ende dengan motif lokal dan warna berkarakter.',
                'is_active' => true,
            ]
        );

        $kopi = Category::updateOrCreate(
            ['slug' => 'kopi-flores-ende'],
            [
                'name' => 'Kopi Flores Ende',
                'description' => 'Biji kopi sangrai pilihan dari wilayah sekitar Ende.',
                'is_active' => true,
            ]
        );

        $kriya = Category::updateOrCreate(
            ['slug' => 'kriya-dan-busana'],
            [
                'name' => 'Kriya & Busana',
                'description' => 'Produk busana dan kerajinan tangan UMKM Ende.',
                'is_active' => true,
            ]
        );

        $productsData = [
            [
                'category_id' => $tenun->id,
                'name' => 'Selendang Tenun Wologai',
                'slug' => 'selendang-tenun-wologai',
                'description' => 'Selendang tenun tangan motif Wologai khas Ende.',
                'price' => 350000,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $tenun->id,
                'name' => 'Sarung Tenun Ranggase',
                'slug' => 'sarung-tenun-ranggase',
                'description' => 'Sarung tenun ikat khas Ende untuk acara adat maupun busana formal.',
                'price' => 750000,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $kopi->id,
                'name' => 'Kopi Arabika Kelimutu Roast',
                'slug' => 'kopi-arabika-kelimutu-roast',
                'description' => 'Kopi sangrai medium-dark khas dataran tinggi Ende.',
                'price' => 85000,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $kriya->id,
                'name' => 'Kemeja Tenun Ende Lengan Panjang',
                'slug' => 'kemeja-tenun-ende-lengan-panjang',
                'description' => 'Kemeja modern beraksen kain tenun Ende untuk dipakai harian.',
                'price' => 275000,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $kriya->id,
                'name' => 'Tote Bag Motif Ende',
                'slug' => 'tote-bag-motif-ende',
                'description' => 'Tas jinjing kanvas kombinasi tenun ikat untuk aktivitas harian.',
                'price' => 145000,
                'image' => null,
                'is_active' => true,
            ],
        ];

        $products = [];
        foreach ($productsData as $item) {
            $products[$item['slug']] = Product::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        $variantsData = [
            [
                'product_id' => $products['selendang-tenun-wologai']->id,
                'warna' => 'Merah Marun',
                'ukuran' => 'Standard',
                'sku' => 'END-SLD-MRH-STD',
                'stok_awal' => 12,
                'stok_sisa' => 10,
            ],
            [
                'product_id' => $products['selendang-tenun-wologai']->id,
                'warna' => 'Hitam Arang',
                'ukuran' => 'Standard',
                'sku' => 'END-SLD-HTM-STD',
                'stok_awal' => 8,
                'stok_sisa' => 7,
            ],
            [
                'product_id' => $products['sarung-tenun-ranggase']->id,
                'warna' => 'Cokelat Tua',
                'ukuran' => 'All Size',
                'sku' => 'END-SRG-CKL-ALL',
                'stok_awal' => 6,
                'stok_sisa' => 5,
            ],
            [
                'product_id' => $products['kopi-arabika-kelimutu-roast']->id,
                'warna' => 'Medium Roast',
                'ukuran' => '250g',
                'sku' => 'END-KPI-KLM-250',
                'stok_awal' => 25,
                'stok_sisa' => 20,
            ],
            [
                'product_id' => $products['kemeja-tenun-ende-lengan-panjang']->id,
                'warna' => 'Navy',
                'ukuran' => 'L',
                'sku' => 'END-KMJ-NVY-L',
                'stok_awal' => 10,
                'stok_sisa' => 8,
            ],
            [
                'product_id' => $products['tote-bag-motif-ende']->id,
                'warna' => 'Cream',
                'ukuran' => 'Medium',
                'sku' => 'END-TOT-CRM-MED',
                'stok_awal' => 15,
                'stok_sisa' => 12,
            ],
        ];

        $variants = [];
        foreach ($variantsData as $v) {
            $variants[$v['sku']] = ProductVariant::updateOrCreate(
                ['sku' => $v['sku']],
                $v
            );
        }

        $movementsData = [
            [
                'product_variant_id' => $variants['END-SLD-MRH-STD']->id,
                'user_id' => $admin->id,
                'type' => 'masuk',
                'quantity' => 12,
                'note' => 'Stok awal kiriman penenun Ende',
            ],
            [
                'product_variant_id' => $variants['END-SLD-MRH-STD']->id,
                'user_id' => $kasir->id,
                'type' => 'keluar',
                'quantity' => 2,
                'note' => 'Penjualan langsung di toko',
            ],
            [
                'product_variant_id' => $variants['END-KPI-KLM-250']->id,
                'user_id' => $admin->id,
                'type' => 'masuk',
                'quantity' => 25,
                'note' => 'Batch sangrai baru kopi Ende',
            ],
            [
                'product_variant_id' => $variants['END-KPI-KLM-250']->id,
                'user_id' => $kasir->id,
                'type' => 'keluar',
                'quantity' => 5,
                'note' => 'Pesanan pelanggan di outlet',
            ],
        ];

        foreach ($movementsData as $m) {
            StockMovement::create($m);
        }
    }
}