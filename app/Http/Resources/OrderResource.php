<?php // app/Http/Resources/OrderResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'order_number'     => $this->order_number,
            'status'           => $this->status,
            'subtotal'         => number_format($this->subtotal, 2, '.', ''),
            'discount_amount'  => number_format($this->discount_amount, 2, '.', ''),
            'total_amount'     => number_format($this->total_amount, 2, '.', ''),
            'delivery_address' => $this->delivery_address,
            'notes'            => $this->notes,
            'rdc_center'       => new RdcCenterResource($this->whenLoaded('rdcCenter')),
            'items'            => OrderItemResource::collection($this->whenLoaded('orderItems')),
            'delivery'         => new DeliveryResource($this->whenLoaded('delivery')),
            'invoice'          => new InvoiceResource($this->whenLoaded('invoice')),
            'created_at'       => $this->created_at?->format('d M Y H:i'),
            'updated_at'       => $this->updated_at?->format('d M Y H:i'),
        ];
    }
}
