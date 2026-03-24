<?php // app/Http/Resources/ProductResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'sku'             => $this->sku,
            'barcode'         => $this->barcode,
            'description'     => $this->description,
            'unit_price'      => number_format($this->unit_price, 2, '.', ''),
            'unit_of_measure' => $this->unit_of_measure,
            'weight_kg'       => (float)$this->weight_kg,
            'is_active'       => (bool)$this->is_active,
            'category'        => new CategoryResource($this->whenLoaded('category')),
            'stock_available' => $this->whenLoaded('inventories', function() {
                return (int)$this->inventories->sum('quantity_available');
            }),
            'active_promotions' => PromotionResource::collection($this->whenLoaded('promotions')),
        ];
    }
}
