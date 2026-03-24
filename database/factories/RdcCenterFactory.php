<?php // database/factories/RdcCenterFactory.php
namespace Database\Factories;

use App\Models\RdcCenter;
use Illuminate\Database\Eloquent\Factories\Factory;

class RdcCenterFactory extends Factory
{
    protected $model = RdcCenter::class;

    public function definition(): array
    {
        return [
            'name' => fake()->city() . ' RDC',
            'code' => fake()->unique()->regexify('[A-Z]{3}'),
            'province' => fake()->randomElement(['North', 'South', 'East', 'West', 'Central']),
            'city' => fake()->city(),
            'contact_email' => fake()->safeEmail(),
            'contact_phone' => fake()->phoneNumber(),
            'latitude' => fake()->latitude(5.9, 9.8),
            'longitude' => fake()->longitude(79.6, 81.9),
            'is_active' => true,
        ];
    }
}
