<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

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

        $kaosOblong = Category::updateOrCreate(
            ['slug' => 'kaos-oblong'],
            [
                'name' => 'Kaos Oblong',
                'description' => 'Koleksi kaos oblong Endeisme lokal brand dengan semangat Timur Pantang Mundur.',
                'is_active' => true,
            ]
        );

        $sizes = ['M', 'L', 'XL', 'XXL', 'XXXL'];

        // Stok di bawah 10 dan dibuat berbeda-beda antar varian
        $stokPool = [
            9, 7, 4, 8, 2,
            6, 3, 9, 5, 1,
            8, 4, 2, 7, 6,
            3, 9, 5, 1, 8,
            7, 2, 6, 4, 9,
            5, 8, 3, 1, 7,
            4, 9, 6, 2, 5,
            8, 1, 7, 3, 9,
            6, 4, 8, 2, 5,
            9, 3, 6, 7, 1,
            2, 8, 5, 9, 4,
            7, 1, 6, 3, 8,
        ];

        $productsData = [
            [
                'name' => 'Edisi Kota Pancasila',
                'is_long_sleeve' => false,
                'price' => 140000,
                'colors' => ['Hitam'],
                'description' => 'Edisi Kota Pancasila sebagai kebanggaan dan apresiasi pada kabupaten Ende yang menjadi Rahimnya Pancasila.',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'FLORES RING OF FIRE 2',
                'is_long_sleeve' => false,
                'price' => 140000,
                'colors' => ['Putih'],
                'description' => 'Lebih dari sekadar kisah letusan, baju ini merangkum petualangan, budaya, cinta, dan pesona alami di jalur Cincin Api Flores.',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Endeisme Rock N Roll',
                'is_long_sleeve' => false,
                'price' => 140000,
                'colors' => ['Hitam'],
                'description' => 'Bebas, lantang, dan tetap berakar pada budaya Ende dengan tagline Timur Pantang Mundur.',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Endeism Street wear',
                'is_long_sleeve' => false,
                'price' => 140000,
                'colors' => ['Putih', 'Hitam'],
                'description' => 'Gaya jalanan yang kasual, edgy, dan berkarakter yang terinspirasi musik hip-hop timur dan budaya street wear.',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Edisi HEXAGON',
                'is_long_sleeve' => false,
                'price' => 140000,
                'colors' => ['Hitam'],
                'description' => 'Edisi HEXAGON dengan semangat Timur Pantang Mundur untuk brand lokal Endeisme.',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Edisi ELIPS STREET',
                'is_long_sleeve' => false,
                'price' => 140000,
                'colors' => ['Putih'],
                'description' => 'Edisi ELIPS STREET dengan kebanggaan lokal Ende, Flores, NTT dan identitas Timur Pantang Mundur.',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Edisi NUSA NIPA',
                'is_long_sleeve' => false,
                'price' => 140000,
                'colors' => ['Hitam'],
                'description' => 'Edisi NUSA NIPA (Endeisme X Flores Island) yang mengangkat nama asli Pulau Flores.',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Kaos Longsleeve edisi Riders',
                'is_long_sleeve' => true,
                'price' => 160000,
                'colors' => ['Putih'],
                'description' => 'Kaos lengan panjang edisi Riders dengan motivasi Timur Pantang Mundur untuk anak timur.',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Edisi Street Resistance Part 2',
                'is_long_sleeve' => true,
                'price' => 160000,
                'colors' => ['Putih'],
                'description' => 'Kaos lengan panjang edisi Street Resistance Part 2 yang terinspirasi pejuang jalanan dan pengelana motor.',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Edisi CREATIVE WAR',
                'is_long_sleeve' => true,
                'price' => 160000,
                'colors' => ['Hitam'],
                'description' => 'Kaos lengan panjang edisi CREATIVE WAR dengan semangat Timur Pantang Mundur di industri kreatif.',
                'image' => null,
                'is_active' => true,
            ],
        ];

        $stokIndex = 0;

        foreach ($productsData as $pIndex => $item) {
            $slug = Str::slug($item['name']) . '-' . ($pIndex + 1);

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $kaosOblong->id,
                    'name' => $item['name'],
                    'slug' => $slug,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'image' => $item['image'],
                    'is_active' => $item['is_active'],
                ]
            );

            foreach ($item['colors'] as $color) {
                $colorCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $color), 0, 3));

                foreach ($sizes as $size) {
                    $stok = $stokPool[$stokIndex % count($stokPool)];
                    $stokIndex++;

                    $sku = 'END-KO-' . ($pIndex + 1) . '-' . $colorCode . '-' . $size;

                    $variant = ProductVariant::updateOrCreate(
                        ['sku' => $sku],
                        [
                            'product_id' => $product->id,
                            'warna' => $color,
                            'ukuran' => $size,
                            'stok_awal' => $stok,
                            'stok_sisa' => $stok,
                        ]
                    );

                    StockMovement::create([
                        'product_variant_id' => $variant->id,
                        'user_id' => $admin->id,
                        'type' => 'masuk',
                        'quantity' => $stok,
                        'note' => 'Stok awal seeder - ' . $item['name'] . ' (' . $color . ' / ' . $size . ')',
                    ]);
                }
            }
        }
    }
}