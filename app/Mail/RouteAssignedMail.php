<?php // app/Mail/RouteAssignedMail.php

namespace App\Mail;

use App\Models\DeliveryRoute;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RouteAssignedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public DeliveryRoute $route)
    {
        $this->route->load(['driver', 'rdcCenter', 'deliveries.order.user']);
    }

    public function build()
    {
        return $this->subject("Delivery Route Assigned – " . ($this->route->scheduled_date ? $this->route->scheduled_date->format('d M Y') : now()->format('d M Y')))
                    ->view('emails.deliveries.route-assigned');
    }
}
