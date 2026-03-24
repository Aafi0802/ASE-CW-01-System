<?php // database/factories/OrderItemFactory.php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id'        => Order::factory(),
            'product_id'      => Product::factory(),
            'quantity'        => $this->faker->numberBetween(1, 10),
            'unit_price'      => $this->faker->randomFloat(2, 10, 500),
            'discount_amount' => 0,
            'line_total'      => function (array $attributes) {
                return $attributes['quantity'] * $attributes['unit_price'];
            },
        ];
    }
}
