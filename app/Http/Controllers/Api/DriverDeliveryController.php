<?php // app/Http/Controllers/Api/DriverDeliveryController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateDeliveryStatusRequest;
use App\Http\Requests\Api\UpdateGpsRequest;
use App\Http\Resources\DeliveryResource;
use App\Models\Delivery;
use App\Services\DeliveryService;
use App\Exceptions\InvalidOrderStatusException;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DriverDeliveryController extends Controller
{
    public function __construct(protected DeliveryService $deliveryService) {}

    public function schedule(Request $request): JsonResponse
    {
        $dateStr = $request->date ?: now()->toDateString();
        $date = Carbon::parse($dateStr);
        
        $deliveries = $this->deliveryService->getDriverSchedule(auth()->user(), $date);

        return DeliveryResource::collection($deliveries)->response();
    }

    public function updateStatus(UpdateDeliveryStatusRequest $request, int $deliveryId): JsonResponse
    {
        $delivery = Delivery::findOrFail($deliveryId);
        $this->authorize('updateStatus', $delivery);
        
        $data = $request->validated();
        $status = $request->status;
        
        if ($request->hasFile('proof_of_delivery')) {
            $file = $request->file('proof_of_delivery');
            $filename = "pod-{$deliveryId}-" . now()->timestamp . "." . $file->getClientOriginalExtension();
            $path = $file->storeAs('proof_of_delivery', $filename, 'public');
            $data['proof_of_delivery_path'] = $path;
        }

        if (isset($request->notes)) {
             $data['delivery_notes'] = $request->notes;
        }

        try {
            $updatedDelivery = $this->deliveryService->updateDeliveryStatus($delivery, $status, $data);
            return (new DeliveryResource($updatedDelivery->load(['deliveryRoute.vehicle', 'order.user'])))->response();
        } catch (InvalidOrderStatusException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }
    }

    public function updateGps(UpdateGpsRequest $request, int $deliveryId): JsonResponse
    {
        $delivery = Delivery::findOrFail($deliveryId);
        $this->authorize('updateGps', $delivery);
        
        $this->deliveryService->updateGps($delivery, $request->gps_lat, $request->gps_lng);

        return response()->json([
            'message'    => "GPS updated",
            'lat'        => $request->gps_lat,
            'lng'        => $request->gps_lng,
            'updated_at' => now()->toDateTimeString()
        ]);
    }

    public function activeDeliveries(): JsonResponse
    {
        $deliveries = Delivery::where('driver_id', auth()->id())
            ->whereIn('status', ['scheduled', 'in_transit'])
            ->with(['order.user', 'deliveryRoute.vehicle'])
            ->get();

        return DeliveryResource::collection($deliveries)->response();
    }
}
