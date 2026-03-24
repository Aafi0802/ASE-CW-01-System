<?php // app/Http/Resources/PaymentResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'method'                => $this->method,
            'amount'                => number_format($this->amount, 2, '.', ''),
            'status'                => $this->status,
            'transaction_reference' => $this->transaction_id, // Match DB field name
            'paid_at'               => $this->created_at->format('d M Y H:i'),
            'collected_by'          => new UserResource($this->whenLoaded('staff')), // Match Model relationship
        ];
    }
}
