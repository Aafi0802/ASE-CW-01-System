<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\RdcCenter;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $rdcs = RdcCenter::all();
        $records = [];

        foreach ($products as $product) {
            foreach ($rdcs as $rdc) {
                // To avoid duplicate constraints on (rdc_center_id, product_id)
                $exists = DB::table('inventories')
                    ->where('rdc_center_id', $rdc->id)
                    ->where('product_id', $product->id)
                    ->exists();
                
                if ($exists) continue;

                $qty = rand(50, 500);
                $records[] = [
                    'rdc_center_id' => $rdc->id,
                    'product_id' => $product->id,
                    'quantity_on_hand' => $qty,
                    'quantity_available' => $qty,
                    'quantity_reserved' => 0,
                    'reorder_level' => rand(20, 50),
                    'reorder_quantity' => rand(100, 200),
                    'last_counted_at' => Carbon::now()->subDays(rand(1, 30)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        $chunks = array_chunk($records, 50);
        foreach ($chunks as $chunk) {
            DB::table('inventories')->insert($chunk);
        }
    }
}
