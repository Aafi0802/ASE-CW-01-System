<?php // app/Services/PaymentService.php
namespace App\Services;

use App\Events\PaymentRecorded;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(protected InvoiceService $invoiceService) {}

    public function recordPayment(Invoice $invoice, array $data): Payment
    {
        return DB::transaction(function () use ($invoice, $data) {
            $payment = Payment::create([
                'order_id'              => $invoice->order_id,
                'invoice_id'            => $invoice->id,
                'method'                => $data['method'],
                'amount'                => $data['amount'],
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'collected_by'          => $data['collected_by'] ?? null,
                'notes'                 => $data['notes'] ?? null,
                'status'                => 'completed',
                'paid_at'               => now(),
            ]);

            $invoice->increment('amount_paid', $data['amount']);
            $invoice->refresh();

            if ($invoice->amount_paid >= $invoice->total_amount) {
                $this->invoiceService->markAsPaid($invoice, $payment);
            }

            event(new PaymentRecorded($payment, $invoice));

            return $payment;
        });
    }

    public function getPaymentSummaryForRdc(int $rdcId, Carbon $from, Carbon $to): array
    {
        $payments = Payment::whereHas('order', fn($q) => $q->where('rdc_center_id', $rdcId))
            ->whereBetween('paid_at', [$from, $to])
            ->where('status', 'completed')
            ->get();

        $totalCollected = $payments->sum('amount');
        $orderCount     = $payments->pluck('order_id')->unique()->count();

        $byMethod = $payments->groupBy('method')->map(fn($group) => $group->sum('amount'))->toArray();

        return [
            'total_collected'     => round($totalCollected, 2),
            'by_method'           => $byMethod,
            'order_count'         => $orderCount,
            'average_order_value' => $orderCount > 0 ? round($totalCollected / $orderCount, 2) : 0,
        ];
    }
}
