<?php // app/Http/Resources/UserResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'email'         => $this->email,
            'phone'         => $this->phone,
            'business_name' => $this->business_name,
            'role'          => $this->roles->first()?->name,
            'rdc_center'    => new RdcCenterResource($this->whenLoaded('rdcCenter')),
            'created_at'    => $this->created_at->format('d M Y'),
        ];
    }
}
