<?php // app/Http/Requests/Api/SubmitReturnRequest.php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class SubmitReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'reason'              => 'required|string|max:1000',
            'items'               => 'required|array|min:1',
            'items.*.order_item_id' => 'required|exists:order_items,id',
            'items.*.quantity'      => 'required|integer|min:1',
            'items.*.condition'     => 'required|in:good,damaged,expired',
        ];
    }
}
