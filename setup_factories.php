<?php
// setup_factories.php
use Illuminate\Database\Eloquent\Factories\Factory;

$factories = [
    'Category' => [
        'name'      => "fake()->words(2, true)",
        'slug'      => "fake()->unique()->slug(2)",
        'is_active' => "true",
    ],
    'RdcCenter' => [
        'name'          => "fake()->city() . ' RDC'",
        'code'          => "fake()->unique()->regexify('[A-Z]{3}')",
        'province'      => "fake()->randomElement(['North', 'South', 'East', 'West', 'Central'])",
        'city'          => "fake()->city()",
        'contact_email' => "fake()->safeEmail()",
        'contact_phone' => "fake()->phoneNumber()",
        'latitude'      => "fake()->latitude(5.9, 9.8)",
        'longitude'     => "fake()->longitude(79.6, 81.9)",
        'is_active'     => "true",
    ],
    'Product' => [
        'name'          => "fake()->words(3, true)",
        'sku'           => "fake()->unique()->regexify('[A-Z]{3}-[0-9]{5}')",
        'price'         => "fake()->randomFloat(2, 50, 5000)",
        'cost_price'    => "fake()->randomFloat(2, 20, 4000)",
        'unit_of_measure' => "'unit'",
        'is_active'     => "true",
        'category_id'   => "\\App\\Models\\Category::factory()",
    ],
    'Inventory' => [
        'rdc_center_id'      => "\\App\\Models\\RdcCenter::factory()",
        'product_id'         => "\\App\\Models\\Product::factory()",
        'quantity_on_hand'   => "fake()->numberBetween(0, 200)",
        'quantity_available' => "fake()->numberBetween(0, 200)",
        'quantity_reserved'  => "0",
        'reorder_level'      => "10",
        'reorder_quantity'   => "50",
    ],
    'Order' => [
        'order_number'    => "fake()->unique()->regexify('ORD-[0-9]{8}-[0-9]{6}')",
        'user_id'         => "\\App\\Models\\User::factory()",
        'rdc_center_id'   => "\\App\\Models\\RdcCenter::factory()",
        'status'          => "fake()->randomElement(['pending','confirmed','dispatched','delivered','cancelled'])",
        'subtotal'        => "fake()->randomFloat(2, 100, 10000)",
        'discount_amount' => "0",
        'total_amount'    => "fake()->randomFloat(2, 100, 10000)",
        'delivery_address' => "fake()->address()",
    ],
    'Invoice' => [
        'order_id'       => "\\App\\Models\\Order::factory()",
        'user_id'        => "\\App\\Models\\User::factory()",
        'invoice_number' => "fake()->unique()->regexify('INV-[0-9]{8}-[0-9]{6}')",
        'total_amount'   => "fake()->randomFloat(2, 100, 10000)",
        'amount_paid'    => "0",
        'status'         => "'unpaid'",
        'due_date'       => "now()->addDays(30)",
        'issued_at'      => "now()",
    ],
    'Payment' => [
        'order_id'   => "\\App\\Models\\Order::factory()",
        'method'     => "fake()->randomElement(['cash','card','online_gateway'])",
        'amount'     => "fake()->randomFloat(2, 100, 5000)",
        'status'     => "'completed'",
        'paid_at'    => "now()",
    ],
    'Vehicle' => [
        'license_plate' => "fake()->unique()->regexify('[A-Z]{2}-[0-9]{4}')",
        'type'          => "fake()->randomElement(['van','truck','motorbike'])",
        'rdc_center_id' => "\\App\\Models\\RdcCenter::factory()",
        'is_active'     => "true",
    ],
    'DeliveryRoute' => [
        'rdc_center_id'  => "\\App\\Models\\RdcCenter::factory()",
        'driver_id'      => "\\App\\Models\\User::factory()",
        'vehicle_id'     => "\\App\\Models\\Vehicle::factory()",
        'scheduled_date' => "now()->toDateString()",
        'status'         => "fake()->randomElement(['scheduled','in_transit','completed'])",
        'created_by'     => "\\App\\Models\\User::factory()",
    ],
    'Delivery' => [
        'order_id'          => "\\App\\Models\\Order::factory()",
        'driver_id'         => "\\App\\Models\\User::factory()",
        'delivery_route_id' => "\\App\\Models\\DeliveryRoute::factory()",
        'status'            => "fake()->randomElement(['scheduled','in_transit','delivered','failed'])",
        'stop_sequence'     => "1",
    ],
    'StockTransfer' => [
        'from_rdc_id'  => "\\App\\Models\\RdcCenter::factory()",
        'to_rdc_id'    => "\\App\\Models\\RdcCenter::factory()",
        'requested_by' => "\\App\\Models\\User::factory()",
        'status'       => "'pending'",
    ],
    'ReturnRequest' => [
        'order_id'       => "\\App\\Models\\Order::factory()",
        'user_id'        => "\\App\\Models\\User::factory()",
        'rdc_center_id'  => "\\App\\Models\\RdcCenter::factory()",
        'reason'         => "fake()->sentence()",
        'status'         => "'pending'",
    ],
    'ReturnItem' => [
        'return_request_id' => "\\App\\Models\\ReturnRequest::factory()",
        'product_id'        => "\\App\\Models\\Product::factory()",
        'quantity'          => "fake()->numberBetween(1, 10)",
        'condition'         => "'good'",
    ],
    'InventoryMovement' => [
        'rdc_center_id' => "\\App\\Models\\RdcCenter::factory()",
        'product_id'    => "\\App\\Models\\Product::factory()",
        'type'          => "'sale'",
        'quantity'      => "fake()->numberBetween(1, 50)",
        'performed_by'  => "\\App\\Models\\User::factory()",
    ],
];

$dir = __DIR__ . '/database/factories';

foreach ($factories as $model => $fields) {
    if ($model === 'User') continue;
    $file = "{$dir}/{$model}Factory.php";

    $lines = [];
    foreach ($fields as $field => $value) {
        $lines[] = "            '{$field}' => {$value},";
    }
    $bodyLines = implode("\n", $lines);

    $content = <<<EOT
<?php // database/factories/{$model}Factory.php
namespace Database\\Factories;

use App\\Models\\{$model};
use Illuminate\\Database\\Eloquent\\Factories\\Factory;

class {$model}Factory extends Factory
{
    protected \$model = {$model}::class;

    public function definition(): array
    {
        return [
{$bodyLines}
        ];
    }
}
EOT;

    file_put_contents($file, $content);
    echo "Generated: {$model}Factory.php\n";
}

echo "All factories done!\n";
?>
