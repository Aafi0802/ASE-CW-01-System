<?php // app/Events/ReturnRequested.php
namespace App\Events;

use App\Models\ReturnRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReturnRequested
{
    use Dispatchable, SerializesModels;

    public function __construct(public ReturnRequest $return) {}
}
