<?php // database/factories/VehicleFactory.php
namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'license_plate' => fake()->unique()->regexify('[A-Z]{2}-[0-9]{4}'),
            'type' => fake()->randomElement(['van','truck','motorbike']),
            'rdc_center_id' => \App\Models\RdcCenter::factory(),
            'is_active' => true,
        ];
    }
}
