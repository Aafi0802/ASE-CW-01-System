<?php // database/factories/StockTransferFactory.php
namespace Database\Factories;

use App\Models\StockTransfer;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockTransferFactory extends Factory
{
    protected $model = StockTransfer::class;

    public function definition(): array
    {
        return [
            'from_rdc_id' => \App\Models\RdcCenter::factory(),
            'to_rdc_id' => \App\Models\RdcCenter::factory(),
            'requested_by' => \App\Models\User::factory(),
            'status' => 'pending',
        ];
    }
}
