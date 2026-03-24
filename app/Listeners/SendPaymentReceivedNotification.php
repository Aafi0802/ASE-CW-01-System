<?php // app/Listeners/SendPaymentReceivedNotification.php
namespace App\Listeners;

use App\Events\PaymentRecorded;
use App\Mail\PaymentReceiptMail;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendPaymentReceivedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(PaymentRecorded $event): void
    {
        $payment = $event->payment;
        $invoice = $event->invoice;
        $invoice->load('order.user');

        if ($invoice->order && $invoice->order->user) {
            $remaining = (float)$invoice->total_amount - (float)$invoice->amount_paid;
            $statusMsg = $invoice->status === 'paid' 
                ? 'Your account is fully settled.' 
                : 'Remaining balance: LKR ' . number_format($remaining, 2) . '.';

            $this->notificationService->notify(
                $invoice->order->user,
                'payment_received',
                "Payment Received",
                "We have received your payment of LKR " . number_format($payment->amount, 2) . " for invoice #{$invoice->invoice_number}. {$statusMsg}",
                ['payment_id' => $payment->id, 'invoice_id' => $invoice->id]
            );

            // Send Email
            Mail::to($invoice->order->user->email)->queue(new PaymentReceiptMail($payment, $invoice));
        }
    }
}
