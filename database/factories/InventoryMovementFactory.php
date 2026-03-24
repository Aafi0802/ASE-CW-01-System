<?php // database/factories/InventoryMovementFactory.php
namespace Database\Factories;

use App\Models\InventoryMovement;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryMovementFactory extends Factory
{
    protected $model = InventoryMovement::class;

    public function definition(): array
    {
        return [
            'rdc_center_id' => \App\Models\RdcCenter::factory(),
            'product_id' => \App\Models\Product::factory(),
            'type' => 'sale',
            'quantity' => fake()->numberBetween(1, 50),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
