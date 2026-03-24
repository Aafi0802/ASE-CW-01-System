<?php // app/Http/Resources/RdcCenterResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RdcCenterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'province'      => $this->province,
            'city'          => $this->city,
            'address'       => $this->address,
            'latitude'      => $this->latitude,
            'longitude'     => $this->longitude,
            'contact_email' => $this->contact_email,
            'contact_phone' => $this->contact_phone,
            'is_active'     => $this->is_active,
        ];
    }
}
