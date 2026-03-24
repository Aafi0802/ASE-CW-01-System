<?php // app/Http/Resources/ReturnRequestResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReturnRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'reason'         => $this->reason,
            'status'         => $this->status,
            'reviewed_at'    => $this->reviewed_at?->format('d M Y H:i'),
            'reviewer_notes' => $this->reviewer_notes,
            'order'          => new OrderResource($this->whenLoaded('order')),
            'items'          => ReturnItemResource::collection($this->whenLoaded('items')),
            'created_at'     => $this->created_at->format('d M Y H:i'),
        ];
    }
}
