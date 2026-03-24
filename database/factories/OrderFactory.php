<?php // database/factories/OrderFactory.php
namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'order_number' => fake()->unique()->regexify('ORD-[0-9]{8}-[0-9]{6}'),
            'user_id' => \App\Models\User::factory(),
            'rdc_center_id' => \App\Models\RdcCenter::factory(),
            'status' => fake()->randomElement(['pending','confirmed','dispatched','delivered','cancelled']),
            'subtotal' => fake()->randomFloat(2, 100, 10000),
            'discount_amount' => 0,
            'total_amount' => fake()->randomFloat(2, 100, 10000),
            'delivery_address' => fake()->address(),
        ];
    }
}
