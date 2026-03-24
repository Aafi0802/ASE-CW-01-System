<?php // app/Events/StockTransferRequested.php
namespace App\Events;

use App\Models\StockTransfer;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockTransferRequested
{
    use Dispatchable, SerializesModels;

    public function __construct(public StockTransfer $transfer) {}
}
