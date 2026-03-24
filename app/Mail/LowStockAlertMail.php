<?php // app/Mail/LowStockAlertMail.php

namespace App\Mail;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LowStockAlertMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Product $product, public Inventory $inventory, public int $currentQty)
    {
        $this->inventory->load('rdcCenter');
    }

    public function build()
    {
        return $this->subject("⚠ Low Stock Alert – {$this->product->name} at {$this->inventory->rdcCenter->name}")
                    ->view('emails.inventory.low-stock');
    }
}
