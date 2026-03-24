<?php // app/Http/Resources/InvoiceResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $balance = (float)$this->total_amount - (float)$this->amount_paid;

        return [
            'id'             => $this->id,
            'invoice_number' => $this->invoice_number,
            'status'         => $this->status,
            'total_amount'   => number_format($this->total_amount, 2, '.', ''),
            'amount_paid'    => number_format($this->amount_paid, 2, '.', ''),
            'balance_due'    => number_format($balance, 2, '.', ''),
            'due_date'       => $this->due_date?->format('d M Y'),
            'paid_at'        => $this->paid_at?->format('d M Y H:i'),
            'is_overdue'     => $this->status === 'unpaid' && $this->due_date?->isPast(),
        ];
    }
}
