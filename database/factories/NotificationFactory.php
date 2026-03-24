<?php // database/factories/NotificationFactory.php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type'    => $this->faker->randomElement(['order_placed', 'payment_received', 'low_stock']),
            'title'   => $this->faker->sentence,
            'message' => $this->faker->paragraph,
            'data'    => [],
            'is_read' => false,
            'read_at' => null,
        ];
    }
}
