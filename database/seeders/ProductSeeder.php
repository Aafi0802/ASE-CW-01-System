<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pureWater = Category::query()->where('name', 'Pure Water')->firstOrFail();
        $softDrinks = Category::query()->where('name', 'Soft Drinks')->firstOrFail();
        $cleaning = Category::query()->where('name', 'Cleaning')->firstOrFail();
        $biscuits = Category::query()->where('name', 'Biscuits')->firstOrFail();

        $products = [
            [
                'category_id' => $pureWater->id,
                'sku' => 'BEV-WATER-500',
                'name' => 'Island Spring Water 500ml',
                'description' => 'Crystal clear natural spring water (pack of 12).',
                'image' => 'https://images.unsplash.com/photo-1523362622666-4c5999f12804?w=500&auto=format&fit=crop&q=60',
                'price' => 12.50,
                'promo_price' => 10.99,
                'promo_starts_at' => now()->subDays(1),
                'promo_ends_at' => now()->addDays(14),
                'is_active' => true,
            ],
            [
                'category_id' => $softDrinks->id,
                'sku' => 'BEV-JUICE-1L',
                'name' => 'Tropical Juice 1L',
                'description' => '100% pure mixed tropical fruit juice.',
                'image' => 'https://images.unsplash.com/photo-1600271886311-fc544cc6a47c?w=500&auto=format&fit=crop&q=60',
                'price' => 4.75,
                'is_active' => true,
            ],
            [
                'category_id' => $cleaning->id,
                'sku' => 'HOU-CLEAN-001',
                'name' => 'All-Purpose Surface Cleaner',
                'description' => 'Powerful surface cleaner 1L.',
                'image' => 'https://images.unsplash.com/photo-1550963295-019d8a8a61c5?w=500&auto=format&fit=crop&q=60',
                'price' => 6.25,
                'is_active' => true,
            ],
            [
                'category_id' => $biscuits->id,
                'sku' => 'SNK-CHIPS-200',
                'name' => 'Honey Biscuits 200g',
                'description' => 'Sweet and crunchy honey glazed biscuits.',
                'image' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=500&auto=format&fit=crop&q=60',
                'price' => 2.90,
                'is_active' => true,
            ],
        ];

        foreach ($products as $p) {
            Product::query()->updateOrCreate(['sku' => $p['sku']], $p);
        }
    }
}
