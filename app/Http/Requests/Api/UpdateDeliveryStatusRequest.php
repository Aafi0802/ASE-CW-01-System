<?php // app/Http/Requests/Api/UpdateDeliveryStatusRequest.php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDeliveryStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'status'            => 'required|in:in_transit,delivered,failed',
            'gps_lat'           => 'nullable|numeric|between:-90,90',
            'gps_lng'           => 'nullable|numeric|between:-180,180',
            'notes'             => 'nullable|string|max:500',
            'failed_reason'     => 'required_if:status,failed|string|max:500',
            'proof_of_delivery' => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
        ];
    }
}
