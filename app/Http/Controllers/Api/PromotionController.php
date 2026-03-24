<?php // app/Http/Controllers/Api/PromotionController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PromotionResource;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;

class PromotionController extends Controller
{
    public function index(): JsonResponse
    {
        $promotions = Promotion::active()
            ->with(['products' => fn($q) => $q->where('is_active', true)->with('category')])
            ->orderBy('ends_at', 'asc')
            ->get();

        return PromotionResource::collection($promotions)->response();
    }

    public function show(int $id): JsonResponse
    {
        $promotion = Promotion::active()
            ->with(['products' => fn($q) => $q->where('is_active', true)->with('category')])
            ->findOrFail($id);

        return (new PromotionResource($promotion))->response();
    }
}
