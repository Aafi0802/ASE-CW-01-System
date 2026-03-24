<?php // database/factories/DeliveryFactory.php
namespace Database\Factories;

use App\Models\Delivery;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeliveryFactory extends Factory
{
    protected $model = Delivery::class;

    public function definition(): array
    {
        return [
            'order_id' => \App\Models\Order::factory(),
            'driver_id' => \App\Models\User::factory(),
            'delivery_route_id' => \App\Models\DeliveryRoute::factory(),
            'status' => fake()->randomElement(['scheduled','in_transit','delivered','failed']),
            'stop_sequence' => 1,
        ];
    }
}
