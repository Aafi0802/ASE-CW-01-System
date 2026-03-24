<?php // app/Http/Controllers/Api/OrderController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PlaceOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidOrderStatusException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only('status');
        $orders = $this->orderService->getCustomerOrders(auth()->user(), $filters);

        return OrderResource::collection($orders)->response();
    }

    public function store(PlaceOrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orderService->placeOrder(auth()->user(), $request->validated());
            return (new OrderResource($order->load(['orderItems.product', 'rdcCenter'])))
                ->response()
                ->setStatusCode(201);
        } catch (InsufficientStockException $e) {
            return response()->json([
                'message'    => $e->getMessage(),
                'product_id' => $e->getProductId(),
                'available'  => $e->getAvailableQty(),
            ], 422);
        }
    }

    public function show(int $id): JsonResponse
    {
        $order = Order::with(['orderItems.product', 'delivery.deliveryRoute.driver', 'invoice', 'rdcCenter'])
            ->findOrFail($id);

        $this->authorize('view', $order);

        return (new OrderResource($order))->response();
    }

    public function cancel(int $id): JsonResponse
    {
        $order = Order::findOrFail($id);
        $this->authorize('cancel', $order);

        try {
            $updatedOrder = $this->orderService->cancelOrder($order, auth()->user());
            return (new OrderResource($updatedOrder->load(['orderItems.product', 'rdcCenter'])))->response();
        } catch (InvalidOrderStatusException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }
    }
}
