<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan folder storage ada
        Storage::makeDirectory('public/products');

        $products = [
            [
                'name' => 'Blouse Wanita',
                'description' => 'Blouse wanita elegan dengan bahan halus dan ringan, nyaman dipakai sepanjang hari. Desain simple namun stylish, cocok untuk tampilan casual maupun semi-formal.',
                'price' => 110000,
                'stock' => 23,
                'image' => 'products/blousewanita.png',
            ],
            [
                'name' => 'Jeans Wanita Highwaist',
                'description' => 'Jeans wanita highwaist dari bahan denim stretch, nyaman dipakai dan membuat tampilan lebih ramping serta stylish.',
                'price' => 90000,
                'stock' => 30,
                'image' => 'products/celanajeanswanitahighwaist.png',
            ],
            [
                'name' => 'Fashion Croptop Wanita V',
                'description' => 'Croptop wanita dengan desain trendy, nyaman dipakai dan cocok untuk gaya casual maupun hangout.',
                'price' => 62000,
                'stock' => 18,
                'image' => 'products/croptopv.png',
            ],
            [
                'name' => 'Celana Cutbray Wanita',
                'description' => 'Celana cutbray wanita dengan potongan flare modern, nyaman dipakai dan memberi kesan kaki lebih jenjang serta stylish.',
                'price' => 96000,
                'stock' => 11,
                'image' => 'products/cutbray.png',
            ],
            [
                'name' => 'Kaos Oversize',
                'description' => 'Kaos oversize dengan bahan adem dan potongan longgar, cocok untuk tampilan casual dan nyaman seharian.',
                'price' => 63000,
                'stock' => 20,
                'image' => 'products/kaoswanita.png',
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}