<?php // app/Http/Resources/ReturnItemResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReturnItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                     => $this->id,
            'quantity'               => (int)$this->quantity,
            'condition'              => $this->condition,
            'product'                => new ProductResource($this->whenLoaded('product')),
            'original_order_item_id' => $this->order_item_id, // Match DB field name
        ];
    }
}
