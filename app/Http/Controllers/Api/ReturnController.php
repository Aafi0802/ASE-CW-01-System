<?php // app/Http/Controllers/Api/ReturnController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SubmitReturnRequest;
use App\Http\Resources\ReturnRequestResource;
use App\Models\Order;
use App\Models\ReturnRequest;
use App\Services\ReturnService;
use Illuminate\Http\JsonResponse;

class ReturnController extends Controller
{
    public function __construct(protected ReturnService $returnService) {}

    public function index(): JsonResponse
    {
        $returns = ReturnRequest::where('user_id', auth()->id())
            ->with(['order', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return ReturnRequestResource::collection($returns)->response();
    }

    public function store(SubmitReturnRequest $request, int $orderId): JsonResponse
    {
        $this->authorize('create', ReturnRequest::class);
        $order = Order::findOrFail($orderId);

        try {
            $return = $this->returnService->submitReturn($order, auth()->user(), $request->validated());
            return (new ReturnRequestResource($return->load(['order', 'items.product'])))
                ->response()
                ->setStatusCode(201);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function show(int $id): JsonResponse
    {
        $return = ReturnRequest::with(['order', 'items.product'])
            ->findOrFail($id);

        $this->authorize('view', $return);

        return (new ReturnRequestResource($return))->response();
    }
}
