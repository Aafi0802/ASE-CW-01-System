<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Vehicle;
use App\Models\RdcCenter;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $rdcs = RdcCenter::all();
        if ($rdcs->isEmpty()) return;

        foreach ($rdcs as $rdc) {
            for ($i = 0; $i < 3; $i++) {
                Vehicle::create([
                    'rdc_center_id' => $rdc->id,
                    'license_plate' => strtoupper(fake()->unique()->bothify('??-####')),
                    'type' => fake()->randomElement(['Van', 'Truck', 'Motorcycle']),
                    'capacity' => fake()->randomFloat(2, 100, 2000),
                    'is_active' => true,
                ]);
            }
        }
    }
}
