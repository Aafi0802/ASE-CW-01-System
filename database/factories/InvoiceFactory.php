<?php // database/factories/InvoiceFactory.php
namespace Database\Factories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'order_id' => \App\Models\Order::factory(),
            'user_id' => \App\Models\User::factory(),
            'invoice_number' => fake()->unique()->regexify('INV-[0-9]{8}-[0-9]{6}'),
            'total_amount' => fake()->randomFloat(2, 100, 10000),
            'amount_paid' => 0,
            'status' => 'unpaid',
            'due_date' => now()->addDays(30),
            'issued_at' => now(),
        ];
    }
}
