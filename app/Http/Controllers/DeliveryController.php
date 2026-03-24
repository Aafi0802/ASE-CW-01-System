<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $role = $user?->primaryRole?->slug;

        $query = Delivery::query()
            ->with(['order.user', 'driver'])
            ->latest();

        if ($role === 'customer') {
            $query->whereHas('order', fn ($q) => $q->where('user_id', $user->id));
        }

        if ($q = $request->string('q')->toString()) {
            $query->where(function ($sub) use ($q) {
                $sub->where('tracking_code', 'like', "%{$q}%")
                    ->orWhereHas('order', fn ($oq) => $oq->where('order_number', 'like', "%{$q}%"));
            });
        }

        $deliveries = $query->paginate(15);
        return view('isdn.deliveries.index', compact('deliveries'));
    }

    public function driverIndex(Request $request): View
    {
        $deliveries = Delivery::with(['order.user'])
            ->where('driver_id', $request->user()->id)
            ->whereIn('status', ['scheduled', 'in_transit', 'In Transit', 'Scheduled'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('isdn.deliveries.driver', compact('deliveries'));
    }

    public function show(Delivery $delivery): View
    {
        $user = auth()->user();
        $role = $user?->primaryRole?->slug;

        if ($role === 'customer' && $delivery->order->user_id !== $user->id) {
            abort(403);
        }

        $delivery->load(['order', 'driver']);
        return view('isdn.deliveries.show', compact('delivery'));
    }

    public function trackingData(\App\Models\Order $order)
    {
        $user = auth()->user();
        $role = $user?->primaryRole?->slug;

        if ($user->hasRole('retail_customer') && $order->user_id !== $user->id) {
            abort(403);
        }

        $delivery = $order->delivery;

        // Smart Geolocation Resolver (Real data -> Regional Defaults -> Global Defaults)
        // If order is at RDC (Pending/Confirmed), courier effectively starts at RDC
        $customerLat = (float)($order->delivery_lat ?? 7.4048); // Sainthamaruthu approx
        $customerLng = (float)($order->delivery_lng ?? 81.8322);

        $rdc = $order->rdcCenter;
        $rdcLat = (float)($rdc?->latitude ?? 7.2917); // Ampara approx
        $rdcLng = (float)($rdc?->longitude ?? 81.6722);

        $driverLat = $delivery?->last_lat ? (float)$delivery->last_lat : $rdcLat;
        $driverLng = $delivery?->last_lng ? (float)$delivery->last_lng : $rdcLng;

        return response()->json([
            'order_status' => $order->status,
            'is_in_transit' => in_array($order->status, ['dispatched', 'shipped', 'in_transit']),
            'customer' => [
                'lat' => $customerLat,
                'lng' => $customerLng,
                'label' => 'Recipient Store',
            ],
            'driver' => [
                'lat' => $driverLat,
                'lng' => $driverLng,
                'label' => 'Current Courier Position',
            ],
            'rdc' => [
                'lat' => $rdcLat,
                'lng' => $rdcLng,
                'name' => $rdc?->name ?? 'Origin Hub',
            ],
            'last_position_at_human' => $delivery?->last_position_at ? $delivery->last_position_at->diffForHumans() : 'Ready for Dispatch',
        ]);
    }





    public function update(Request $request, Delivery $delivery): RedirectResponse
    {
        $role = $request->user()?->primaryRole?->slug;
        if (! in_array($role, ['admin', 'logistics_staff'], true)) {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:Scheduled,In Transit,Delivered,Failed'],
            'route_notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($data['status'] === 'Delivered' && ! $delivery->delivered_at) {
            $data['delivered_at'] = now();
        }

        $delivery->update($data);
        return back()->with('status', 'Delivery updated.');
    }

    public function updateLocation(Request $request, Delivery $delivery)
    {
        if ($delivery->driver_id !== $request->user()->id && !in_array($request->user()->primaryRole->slug ?? '', ['admin', 'logistics_staff'])) {
            abort(403);
        }

        $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $delivery->update([
            'last_lat' => $request->lat,
            'last_lng' => $request->lng,
            'last_position_at' => now(),
        ]);

        return response()->json(['success' => true, 'last_position_at' => $delivery->last_position_at]);
    }

    public function updateDriverStatus(Request $request, Delivery $delivery)
    {
        if ($delivery->driver_id !== $request->user()->id) {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:Scheduled,In Transit,Delivered,Failed'],
            'route_notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($data['status'] === 'Delivered' && ! $delivery->delivered_at) {
            $data['delivered_at'] = now();
        }

        $delivery->update($data);
        \App\Services\NotificationService::sendOrderStatusUpdate($delivery->order);
        return back()->with('status', 'Status updated successfully.');
    }

    public function confirmCollection(Request $request, Delivery $delivery)
    {
        $data = $request->validate([
            'collection_method' => ['required', 'in:Cash,Cheque'],
            'cheque_number' => ['nullable', 'string', 'required_if:collection_method,Cheque'],
            'collection_notes' => ['nullable', 'string'],
        ]);

        $order = $delivery->order;
        
        $payment = \App\Models\Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'amount' => $order->total_amount,
                'method' => $data['collection_method'],
                'status' => 'Paid',
                'paid_at' => now(),
                'reference' => 'COL-' . strtoupper(\Illuminate\Support\Str::random(10)),
                'collected_by_id' => auth()->id(),
                'collection_method' => $data['collection_method'],
                'cheque_number' => $data['cheque_number'],
                'collection_notes' => $data['collection_notes'],
            ]
        );

        $order->update(['status' => 'Delivered']);
        $delivery->update(['status' => 'Delivered']);

        return back()->with('status', 'Field Payment Collected! Delivery and Order marked as Delivered.');
    }
}
