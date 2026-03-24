<?php // app/Events/StockTransferApproved.php
namespace App\Events;

use App\Models\StockTransfer;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockTransferApproved
{
    use Dispatchable, SerializesModels;

    public function __construct(public StockTransfer $transfer, public User $approvedBy) {}
}
