<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\RdcCenter;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rdcs = RdcCenter::query()->get();
        $products = Product::query()->get();

        foreach ($rdcs as $rdc) {
            foreach ($products as $product) {
                Inventory::query()->updateOrCreate(
                    ['rdc_center_id' => $rdc->id, 'product_id' => $product->id],
                    [
                        'quantity' => random_int(5, 120),
                        'reorder_level' => 15,
                    ]
                );
            }
        }
    }
}
