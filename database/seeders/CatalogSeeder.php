<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'SSD & Penyimpanan' => Category::query()->firstOrCreate(['name' => 'SSD & Penyimpanan']),
            'RAM & Memori' => Category::query()->firstOrCreate(['name' => 'RAM & Memori']),
            'Aksesoris & Periferal' => Category::query()->firstOrCreate(['name' => 'Aksesoris & Periferal']),
        ];

        $products = [
            [
                'category_id' => $categories['SSD & Penyimpanan']->id,
                'sku' => 'SSD-NVME-512',
                'name' => 'SSD NVMe Gen4 512GB',
                'cost_price' => 520000,
                'sell_price' => 645000,
                'stock' => 15,
                'warranty_months' => 36,
            ],
            [
                'category_id' => $categories['RAM & Memori']->id,
                'sku' => 'RAM-DDR4-16G',
                'name' => 'RAM DDR4 16GB 3200MHz',
                'cost_price' => 410000,
                'sell_price' => 495000,
                'stock' => 20,
                'warranty_months' => 24,
            ],
            [
                'category_id' => $categories['Aksesoris & Periferal']->id,
                'sku' => 'MS-WRL-01',
                'name' => 'Mouse Wireless Ergonomis',
                'cost_price' => 85000,
                'sell_price' => 125000,
                'stock' => 30,
                'warranty_months' => 12,
            ],
            [
                'category_id' => $categories['Aksesoris & Periferal']->id,
                'sku' => 'CBL-HDMI-2M',
                'name' => 'Kabel HDMI 2.0 2 Meter',
                'cost_price' => 25000,
                'sell_price' => 45000,
                'stock' => 40,
                'warranty_months' => 0,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['sku' => $product['sku']],
                $product
            );
        }

        $customers = [
            [
                'name' => 'Pelanggan Umum',
                'phone' => '081100000000',
                'address' => 'Toko / Walk-in',
            ],
            [
                'name' => 'CV Sinar Teknologi',
                'phone' => '081298765432',
                'address' => 'Jl. Merdeka No. 45, Bandung',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::query()->firstOrCreate(
                ['phone' => $customer['phone']],
                $customer
            );
        }
    }
}