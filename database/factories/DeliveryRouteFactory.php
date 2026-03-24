<?php // database/factories/DeliveryRouteFactory.php
namespace Database\Factories;

use App\Models\DeliveryRoute;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeliveryRouteFactory extends Factory
{
    protected $model = DeliveryRoute::class;

    public function definition(): array
    {
        return [
            'rdc_center_id' => \App\Models\RdcCenter::factory(),
            'driver_id' => \App\Models\User::factory(),
            'vehicle_id' => \App\Models\Vehicle::factory(),
            'scheduled_date' => now()->toDateString(),
            'status' => fake()->randomElement(['scheduled','in_transit','completed']),
            'created_by' => \App\Models\User::factory(),
        ];
    }
}
