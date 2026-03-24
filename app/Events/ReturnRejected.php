<?php // app/Events/ReturnRejected.php
namespace App\Events;

use App\Models\ReturnRequest;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReturnRejected
{
    use Dispatchable, SerializesModels;

    public function __construct(public ReturnRequest $return, public User $reviewer) {}
}
