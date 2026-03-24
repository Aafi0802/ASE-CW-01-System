<?php // app/Http/Resources/PromotionResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PromotionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'description'      => $this->description,
            'discount_type'    => $this->discount_type,
            'discount_value'   => number_format($this->discount_value, 2, '.', ''),
            'min_order_amount' => number_format($this->min_order_amount, 2, '.', ''),
            'min_order_qty'    => (int)$this->min_order_qty,
            'starts_at'        => $this->starts_at?->format('d M Y'),
            'ends_at'          => $this->ends_at?->format('d M Y'),
            'is_active'        => (bool)$this->is_active,
            'products'         => ProductResource::collection($this->whenLoaded('products')),
        ];
    }
}
