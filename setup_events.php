<?php
// Script to create all Event stubs needed by Service classes
$events = [
    'OrderPlaced'            => 'order',
    'OrderConfirmed'         => 'order',
    'OrderCancelled'         => 'order',
    'OrderDelivered'         => 'order',
    'StockTransferRequested' => 'transfer',
    'StockTransferApproved'  => 'transfer',
    'StockTransferCompleted' => 'transfer',
    'DeliveryRouteCreated'   => 'route',
    'DeliveryFailed'         => 'delivery',
    'InvoiceGenerated'       => 'invoice',
    'PaymentRecorded'        => 'payment',
    'ReturnRequested'        => 'returnRequest',
    'ReturnApproved'         => 'returnRequest',
    'ReturnRejected'         => 'returnRequest',
];

$paramTypes = [
    'order'         => 'App\\Models\\Order',
    'transfer'      => 'App\\Models\\StockTransfer',
    'route'         => 'App\\Models\\DeliveryRoute',
    'delivery'      => 'App\\Models\\Delivery',
    'invoice'       => 'App\\Models\\Invoice',
    'payment'       => 'App\\Models\\Payment',
    'returnRequest' => 'App\\Models\\ReturnRequest',
];

$dir = __DIR__ . '/app/Events';
if (!is_dir($dir)) mkdir($dir, 0777, true);

foreach ($events as $eventName => $paramKey) {
    $paramType = $paramTypes[$paramKey];
    $shortClass = ltrim(strrchr($paramType, '\\'), '\\') ?: $paramType;
    $varName = lcfirst($shortClass);

    $content = <<<EOT
<?php // app/Events/{$eventName}.php
namespace App\\Events;

use {$paramType};
use Illuminate\\Foundation\\Events\\Dispatchable;
use Illuminate\\Queue\\SerializesModels;

class {$eventName}
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly {$shortClass} \${$varName}) {}
}
EOT;

    file_put_contents("{$dir}/{$eventName}.php", $content);
    echo "Created: app/Events/{$eventName}.php\n";
}

echo "All events created!\n";
