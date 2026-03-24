<?php // database/factories/PaymentFactory.php
namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'order_id' => \App\Models\Order::factory(),
            'method' => fake()->randomElement(['cash','card','online_gateway']),
            'amount' => fake()->randomFloat(2, 100, 5000),
            'status' => 'Paid',
            'paid_at' => now(),
        ];
    }
}
