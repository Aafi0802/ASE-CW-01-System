<?php // app/Http/Requests/Api/PlaceOrderRequest.php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'rdc_center_id'     => 'required|exists:rdc_centers,id',
            'delivery_address'  => 'required|string|max:500',
            'notes'             => 'nullable|string|max:1000',
            'items'             => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.quantity'     => 'required|integer|min:1|max:999',
            'items.*.promotion_id' => 'nullable|exists:promotions,id',
        ];
    }
}
