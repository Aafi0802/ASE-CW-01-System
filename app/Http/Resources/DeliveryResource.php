<?php // app/Http/Resources/DeliveryResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                     => $this->id,
            'status'                 => $this->status,
            'stop_sequence'          => (int)$this->stop_sequence,
            'gps_lat'                => (float)$this->gps_lat,
            'gps_lng'                => (float)$this->gps_lng,
            'estimated_delivery_at'  => $this->estimated_delivery_at?->format('d M Y H:i'),
            'actual_departure_at'    => $this->actual_departure_at?->format('d M Y H:i'),
            'delivered_at'           => $this->delivered_at?->format('d M Y H:i'),
            'failed_reason'          => $this->failed_reason,
            'driver'                 => new UserResource($this->whenLoaded('driver', function() {
                return $this->driver;
            }) ?: $this->whenLoaded('deliveryRoute', function() {
                return $this->deliveryRoute->driver;
            })),
            'proof_of_delivery_url'  => $this->proof_of_delivery_url,
        ];
    }
}
