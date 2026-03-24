<?php // database/factories/InventoryFactory.php
namespace Database\Factories;

use App\Models\Inventory;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    protected $model = Inventory::class;

    public function definition(): array
    {
        return [
            'rdc_center_id' => \App\Models\RdcCenter::factory(),
            'product_id' => \App\Models\Product::factory(),
            'quantity_on_hand' => fake()->numberBetween(0, 200),
            'quantity_available' => fake()->numberBetween(0, 200),
            'quantity_reserved' => 0,
            'reorder_level' => 10,
            'reorder_quantity' => 50,
        ];
    }
}
