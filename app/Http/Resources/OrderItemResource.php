<?php // app/Http/Resources/OrderItemResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'quantity'        => (int)$this->quantity,
            'unit_price'      => number_format($this->unit_price, 2, '.', ''),
            'discount_amount' => number_format($this->discount_amount, 2, '.', ''),
            'line_total'      => number_format($this->line_total, 2, '.', ''),
            'product'         => new ProductResource($this->whenLoaded('product')),
            'promotion'       => new PromotionResource($this->whenLoaded('promotion')),
        ];
    }
}
