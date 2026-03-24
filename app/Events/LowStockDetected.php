<?php // app/Events/LowStockDetected.php
namespace App\Events;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LowStockDetected
{
    use Dispatchable, SerializesModels;

    public function __construct(public Inventory $inventory, public Product $product, public int $currentQty) {}
}
