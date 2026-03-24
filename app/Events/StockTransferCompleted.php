<?php // app/Events/StockTransferCompleted.php
namespace App\Events;

use App\Models\StockTransfer;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockTransferCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public StockTransfer $transfer) {}
}
