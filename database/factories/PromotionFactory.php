<?php // database/factories/PromotionFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PromotionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'             => $this->faker->words(3, true),
            'description'      => $this->faker->paragraph,
            'discount_type'    => $this->faker->randomElement(['percentage', 'fixed']),
            'discount_value'   => $this->faker->randomFloat(2, 5, 50),
            'min_order_amount' => $this->faker->randomFloat(2, 100, 1000),
            'min_order_qty'    => $this->faker->numberBetween(1, 5),
            'starts_at'        => now()->subDays(7),
            'ends_at'          => now()->addDays(30),
            'is_active'        => true,
        ];
    }
}
