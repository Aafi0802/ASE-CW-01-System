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
        $beverages = Category::query()->where('name', 'Beverages')->firstOrFail();
        $household = Category::query()->where('name', 'Household')->firstOrFail();
        $snacks = Category::query()->where('name', 'Snacks')->firstOrFail();

        $products = [
            [
                'category_id' => $beverages->id,
                'sku' => 'BEV-WATER-500',
                'name' => 'Island Spring Water 500ml',
                'description' => 'Bottled water (pack of 12).',
                'price' => 12.50,
                'promo_price' => 10.99,
                'promo_starts_at' => now()->subDays(1),
                'promo_ends_at' => now()->addDays(14),
                'is_active' => true,
            ],
            [
                'category_id' => $beverages->id,
                'sku' => 'BEV-JUICE-1L',
                'name' => 'Tropical Juice 1L',
                'description' => 'Mixed tropical fruit juice.',
                'price' => 4.75,
                'is_active' => true,
            ],
            [
                'category_id' => $household->id,
                'sku' => 'HOU-CLEAN-001',
                'name' => 'Multi-Surface Cleaner',
                'description' => 'All-purpose cleaner 1L.',
                'price' => 6.25,
                'is_active' => true,
            ],
            [
                'category_id' => $snacks->id,
                'sku' => 'SNK-CHIPS-200',
                'name' => 'Salted Chips 200g',
                'description' => 'Crispy salted potato chips.',
                'price' => 2.90,
                'is_active' => true,
            ],
        ];

        foreach ($products as $p) {
            Product::query()->updateOrCreate(['sku' => $p['sku']], $p);
        }
    }
}
