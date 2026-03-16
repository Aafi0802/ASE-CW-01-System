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
}
