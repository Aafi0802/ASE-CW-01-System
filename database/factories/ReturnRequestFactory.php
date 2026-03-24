<?php // database/factories/ReturnRequestFactory.php
namespace Database\Factories;

use App\Models\ReturnRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReturnRequestFactory extends Factory
{
    protected $model = ReturnRequest::class;

    public function definition(): array
    {
        return [
            'order_id' => \App\Models\Order::factory(),
            'user_id' => \App\Models\User::factory(),
            'rdc_center_id' => \App\Models\RdcCenter::factory(),
            'reason' => fake()->sentence(),
            'status' => 'pending',
        ];
    }
}
