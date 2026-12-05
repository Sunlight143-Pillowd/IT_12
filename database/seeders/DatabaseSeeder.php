<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@davaobosscomputer.com'],
            [
                'name' => 'Site Admin',
                'password' => bcrypt('admin123'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        $products = [
            ['name' => 'Boss Strike ITX', 'type' => 'desktop', 'category' => 'Ready to Ship', 'price' => 54999, 'stock_quantity' => 14, 'low_stock_threshold' => 5, 'stock_location' => 'warehouse', 'image_path' => 'products/3N2lr3q3LeDrWS8NQoGsPHmtcMC84Ji69Gk3q0LH.jpg'],
            ['name' => 'Boss Vanguard Mid', 'type' => 'desktop', 'category' => 'Ready to Ship', 'price' => 74999, 'stock_quantity' => 11, 'low_stock_threshold' => 5, 'stock_location' => 'warehouse', 'image_path' => 'categories/1jTumgBf3ozP25LWEDSI8meNgdhwCLnddeSknYNq.jpg'],
            ['name' => 'Boss Apex 4K', 'type' => 'desktop', 'category' => 'Gaming', 'price' => 119999, 'stock_quantity' => 7, 'low_stock_threshold' => 5, 'stock_location' => 'store', 'image_path' => 'products/CxNOoMnARYkrQiwRf9wploW5lXIUULzImvPl7Kwl.jpg'],
            ['name' => 'Boss Nomad 15', 'type' => 'laptop', 'category' => 'Thin & Light', 'price' => 69999, 'stock_quantity' => 8, 'low_stock_threshold' => 5, 'stock_location' => 'warehouse', 'image_path' => 'products/NDTThhwZdO1YBxrgiFyND1l5s0jXp2e46itvy2rS.jpg'],
            ['name' => 'Boss Overclock 16', 'type' => 'laptop', 'category' => 'Performance', 'price' => 94999, 'stock_quantity' => 6, 'low_stock_threshold' => 5, 'stock_location' => 'store', 'image_path' => 'products/kAYE23KfKnWOmdzzau3pcggfvcJnGeIOUTjRqSC4.jpg'],
            ['name' => 'Boss Mechanical Keyboard', 'type' => 'accessory', 'category' => 'Peripherals', 'price' => 3499, 'stock_quantity' => 18, 'low_stock_threshold' => 5, 'stock_location' => 'store', 'image_path' => 'products/vgolPDjGOgGZ04u84typwgUblOjLpu6OzbznFuqf.jpg'],
            ['name' => 'Boss Wireless Mouse', 'type' => 'accessory', 'category' => 'Peripherals', 'price' => 2299, 'stock_quantity' => 27, 'low_stock_threshold' => 5, 'stock_location' => 'warehouse', 'image_path' => 'products/GukOLwKANPFr38OfF8QMj11Pv62LUKK49ochNKW1.jpg'],
            ['name' => '27\" 1440p Monitor', 'type' => 'accessory', 'category' => 'Displays', 'price' => 12999, 'stock_quantity' => 4, 'low_stock_threshold' => 5, 'stock_location' => 'store', 'image_path' => 'products/RcaZjdmeTQrLV53IIIFKbSliPK2l2tqLl1G6Nlsc.jpg'],
            ['name' => 'AMD Ryzen 5 5600', 'sku' => 'CPU-R5600', 'type' => 'cpu', 'category' => 'CPU', 'price' => 8999, 'stock_quantity' => 8, 'low_stock_threshold' => 2, 'stock_location' => 'warehouse'],
            ['name' => 'Intel Core i5-12400F', 'sku' => 'CPU-I512400F', 'type' => 'cpu', 'category' => 'CPU', 'price' => 10999, 'stock_quantity' => 6, 'low_stock_threshold' => 2, 'stock_location' => 'warehouse'],
            ['name' => 'MSI B550M Pro-VDH', 'sku' => 'MB-B550M', 'type' => 'motherboard', 'category' => 'Mother Board', 'price' => 6499, 'stock_quantity' => 7, 'low_stock_threshold' => 2, 'stock_location' => 'warehouse'],
            ['name' => 'Gigabyte B760M DS3H', 'sku' => 'MB-B760M', 'type' => 'motherboard', 'category' => 'Mother Board', 'price' => 7999, 'stock_quantity' => 5, 'low_stock_threshold' => 2, 'stock_location' => 'warehouse'],
            ['name' => 'NVIDIA GeForce RTX 4060', 'sku' => 'GPU-RTX4060', 'type' => 'gpu', 'category' => 'GPU', 'price' => 18999, 'stock_quantity' => 5, 'low_stock_threshold' => 2, 'stock_location' => 'store'],
            ['name' => 'AMD Radeon RX 7600', 'sku' => 'GPU-RX7600', 'type' => 'gpu', 'category' => 'GPU', 'price' => 16999, 'stock_quantity' => 4, 'low_stock_threshold' => 2, 'stock_location' => 'store'],
            ['name' => 'Corsair Vengeance 16GB DDR4', 'sku' => 'RAM-CV16D4', 'type' => 'ram', 'category' => 'RAM', 'price' => 3299, 'stock_quantity' => 12, 'low_stock_threshold' => 3, 'stock_location' => 'warehouse'],
            ['name' => 'Kingston Fury 32GB DDR5', 'sku' => 'RAM-KF32D5', 'type' => 'ram', 'category' => 'RAM', 'price' => 5999, 'stock_quantity' => 8, 'low_stock_threshold' => 3, 'stock_location' => 'warehouse'],
            ['name' => 'Samsung 980 1TB NVMe SSD', 'sku' => 'SSD-9801TB', 'type' => 'storage', 'category' => 'Storage', 'price' => 4999, 'stock_quantity' => 10, 'low_stock_threshold' => 3, 'stock_location' => 'warehouse'],
            ['name' => 'Seagate Barracuda 2TB HDD', 'sku' => 'HDD-ST2TB', 'type' => 'storage', 'category' => 'Storage', 'price' => 3299, 'stock_quantity' => 9, 'low_stock_threshold' => 3, 'stock_location' => 'warehouse'],
            ['name' => 'Corsair CX650M 650W', 'sku' => 'PSU-CX650M', 'type' => 'power_supply', 'category' => 'PSU', 'price' => 4999, 'stock_quantity' => 7, 'low_stock_threshold' => 2, 'stock_location' => 'warehouse'],
            ['name' => 'EVGA 750 BR 750W', 'sku' => 'PSU-E750BR', 'type' => 'power_supply', 'category' => 'PSU', 'price' => 5999, 'stock_quantity' => 5, 'low_stock_threshold' => 2, 'stock_location' => 'warehouse'],
            ['name' => 'NZXT H510 Case', 'sku' => 'CASE-H510', 'type' => 'case', 'category' => 'PC Case', 'price' => 3999, 'stock_quantity' => 6, 'low_stock_threshold' => 2, 'stock_location' => 'store'],
            ['name' => 'DeepCool CH510 Case', 'sku' => 'CASE-CH510', 'type' => 'case', 'category' => 'PC Case', 'price' => 4499, 'stock_quantity' => 5, 'low_stock_threshold' => 2, 'stock_location' => 'store'],
            ['name' => 'Cooler Master Hyper 212', 'sku' => 'COOL-H212', 'type' => 'cpu_cooler', 'category' => 'CPU Cooler', 'price' => 2999, 'stock_quantity' => 8, 'low_stock_threshold' => 2, 'stock_location' => 'warehouse'],
            ['name' => 'DeepCool AK400', 'sku' => 'COOL-AK400', 'type' => 'cpu_cooler', 'category' => 'CPU Cooler', 'price' => 2499, 'stock_quantity' => 9, 'low_stock_threshold' => 2, 'stock_location' => 'warehouse'],
        ];

        foreach ($products as $product) {
            Category::firstOrCreate(
                ['slug' => Str::slug($product['category'])],
                ['name' => $product['category']]
            );

            $slug = Str::slug($product['name']);
            $productRecord = Product::query()
                ->where('slug', $slug)
                ->orWhere('name', $product['name'])
                ->first();

            if (! $productRecord) {
                $productRecord = Product::create([
                    'name' => $product['name'],
                    'slug' => $slug,
                    'sku' => $product['sku'] ?? null,
                    'type' => $product['type'],
                    'category' => $product['category'],
                    'price' => $product['price'],
                    'stock_quantity' => $product['stock_quantity'],
                    'low_stock_threshold' => $product['low_stock_threshold'],
                    'stock_location' => $product['stock_location'],
                    'description' => 'System inventory item',
                    'is_active' => true,
                    'image_path' => $product['image_path'] ?? null,
                ]);
            }

            if (($product['sku'] ?? null) && ! $productRecord->sku) {
                $productRecord->update(['sku' => $product['sku']]);
            }

            if (! $productRecord->image_path && isset($product['image_path'])) {
                $productRecord->update(['image_path' => $product['image_path']]);
            }
        }
    }
}
