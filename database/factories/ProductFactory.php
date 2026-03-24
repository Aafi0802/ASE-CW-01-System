<?php // database/factories/ProductFactory.php
namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'sku' => fake()->unique()->regexify('[A-Z]{3}-[0-9]{5}'),
            'price' => fake()->randomFloat(2, 50, 5000),
            'cost_price' => fake()->randomFloat(2, 20, 4000),
            'unit_of_measure' => 'unit',
            'is_active' => true,
            'category_id' => \App\Models\Category::factory(),
        ];
    }
}
