<?php // database/factories/ReturnItemFactory.php
namespace Database\Factories;

use App\Models\ReturnItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReturnItemFactory extends Factory
{
    protected $model = ReturnItem::class;

    public function definition(): array
    {
        return [
            'return_request_id' => \App\Models\ReturnRequest::factory(),
            'product_id' => \App\Models\Product::factory(),
            'quantity' => fake()->numberBetween(1, 10),
            'condition' => 'good',
        ];
    }
}
