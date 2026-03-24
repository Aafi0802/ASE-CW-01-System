<?php // app/Listeners/SendReturnDecisionNotification.php
namespace App\Listeners;

use App\Events\ReturnApproved;
use App\Events\ReturnRejected;
use App\Mail\ReturnStatusMail;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendReturnDecisionNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(mixed $event): void
    {
        $return = $event->return;
        $return->load(['order', 'customer']);
        
        $customer = $return->customer;
        if (!$customer) return;

        $decision = ($event instanceof ReturnApproved) ? 'approved' : 'rejected';

        if ($decision === 'approved') {
            $this->notificationService->notify(
                $customer,
                'return_approved',
                "Return Request Approved",
                "Your return request for order " . ($return->order->order_number ?? 'N/A') . " has been approved. Eligible items will be refunded or replaced."
            );
        } else {
            $this->notificationService->notify(
                $customer,
                'return_rejected',
                "Return Request Rejected",
                "Your return request for order " . ($return->order->order_number ?? 'N/A') . " was not approved. Reason: {$return->reviewer_notes}."
            );
        }

        // Send Email
        Mail::to($customer->email)->queue(new ReturnStatusMail($return, $decision));
    }
}
