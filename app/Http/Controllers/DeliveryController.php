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
        $role = $user?->role?->slug;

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
            ->whereIn('status', ['Scheduled', 'In Transit'])
            ->orderBy('scheduled_at')
            ->get();

        return view('isdn.deliveries.driver', compact('deliveries'));
    }

    public function show(Delivery $delivery): View
    {
        $user = auth()->user();
        $role = $user?->role?->slug;

        if ($role === 'customer' && $delivery->order->user_id !== $user->id) {
            abort(403);
        }

        $delivery->load(['order', 'driver']);
        return view('isdn.deliveries.show', compact('delivery'));
    }

    public function trackingData(Delivery $delivery)
    {
        $user = auth()->user();
        $role = $user?->role?->slug;

        if ($role === 'customer' && $delivery->order->user_id !== $user->id) {
            abort(403);
        }

        return response()->json([
            'last_lat' => $delivery->last_lat,
            'last_lng' => $delivery->last_lng,
            'last_position_at_human' => $delivery->last_position_at ? $delivery->last_position_at->diffForHumans() : '-',
        ]);
    }

    public function update(Request $request, Delivery $delivery): RedirectResponse
    {
        $role = $request->user()?->role?->slug;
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
        if ($delivery->driver_id !== $request->user()->id && !in_array($request->user()->role->slug ?? '', ['admin', 'logistics_staff'])) {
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
        return back()->with('status', 'Status updated successfully.');
    }
}
