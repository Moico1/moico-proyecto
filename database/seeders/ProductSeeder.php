<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'iPhone 14 Pro 256GB',
                'description' => 'Smartphone Apple de alto rendimiento con pantalla Super Retina XDR y cámaras Pro.',
                'price' => 999.00,
                'stock' => 8,
                'sku' => 'IP14P-256',
                'category' => 'iphone',
                'brand' => 'Apple',
                'device_type' => 'celular',
                'is_featured' => true,
                'tags' => ['iphone','celular','premium'],
                'image_path' => null,
            ],
            [
                'name' => 'Laptop Gamer RTX 4060',
                'description' => 'Portátil de alto desempeño para gaming con GPU RTX 4060 y 16GB RAM.',
                'price' => 1499.00,
                'stock' => 5,
                'sku' => 'LPG-4060-16',
                'category' => 'pc',
                'brand' => 'Asus',
                'device_type' => 'pc',
                'is_featured' => true,
                'tags' => ['pc','gamer'],
                'image_path' => null,
            ],
            [
                'name' => 'Xiaomi Redmi Note 13',
                'description' => 'Calidad-precio imbatible con batería de larga duración y cámara versátil.',
                'price' => 289.00,
                'stock' => 20,
                'sku' => 'RN13-128',
                'category' => 'celular',
                'brand' => 'Xiaomi',
                'device_type' => 'celular',
                'is_featured' => false,
                'tags' => ['celular','android'],
                'image_path' => null,
            ],
        ];

        foreach ($items as $data) {
            Product::updateOrCreate(['sku' => $data['sku'] ?? null, 'name' => $data['name']], $data);
        }
    }
}
