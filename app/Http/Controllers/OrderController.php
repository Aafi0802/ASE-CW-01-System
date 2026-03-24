<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Mail\OrderPlacedMail;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $user = auth()->user();
        $role = $user?->primaryRole?->slug;

        $query = Order::query()->with(['user', 'rdcCenter'])->latest();

        if ($user->hasRole('retail_customer')) {
            $query->where('user_id', $user->id);
        } elseif ($user->hasAnyRole(['rdc_manager', 'rdc_clerk']) && $user->rdc_center_id) {
            $query->where('rdc_center_id', $user->rdc_center_id);
        }

        $orders = $query->paginate(15);
        
        $view = 'isdn.orders.index';
        if ($user->hasRole('retail_customer')) {
            $view = 'isdn.customer.orders.index';
        }

        return view($view, compact('orders'));
    }

    public function dashboard(): View
    {
        $user = auth()->user();
        $recentOrders = $user->orders()->latest()->take(5)->get();
        return view('isdn.customer.dashboard', compact('recentOrders'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorizeCustomer();

        $rdcCenters = RdcCenter::query()->orderBy('code')->get();
        $products = Product::query()->with('category')->where('is_active', true)->orderBy('name')->get();

        return view('isdn.orders.create', compact('rdcCenters', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeCustomer();

        $data = $request->validate([
            'rdc_center_id' => ['required', 'exists:rdc_centers,id'],
            'items' => ['required', 'array'],
            'delivery_lat' => ['required', 'numeric'],
            'delivery_lng' => ['required', 'numeric'],
        ]);

        /** @var array<string, mixed> $items */
        $items = $data['items'];
        $items = collect($items)
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);

        if ($items->isEmpty()) {
            return back()->withErrors(['items' => 'Please add at least one product quantity.'])->withInput();
        }

        $rdcCenterId = (int) $data['rdc_center_id'];
        $productIds = $items->keys()->map(fn ($id) => (int) $id)->all();

        return DB::transaction(function () use ($rdcCenterId, $productIds, $items) {
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Validate inventory
            $inventories = Inventory::query()
                ->where('rdc_center_id', $rdcCenterId)
                ->whereIn('product_id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('product_id');

            foreach ($items as $productId => $qty) {
                $inv = $inventories->get((int) $productId);
                if (! $inv || $inv->quantity < $qty) {
                    $name = $products->get((int) $productId)?->name ?? ('Product #'.$productId);
                    return back()->withErrors(['items' => "Insufficient stock for {$name}."])->withInput();
                }
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'rdc_center_id' => $rdcCenterId,
                'order_number' => 'ORD-'.now()->format('Ymd-His').'-'.Str::upper(Str::random(6)),
                'status' => 'pending',
                'total_amount' => 0,
                'delivery_lat' => $data['delivery_lat'] ?? null,
                'delivery_lng' => $data['delivery_lng'] ?? null,
            ]);

            $total = 0;
            foreach ($items as $productId => $qty) {
                $product = $products->get((int) $productId);
                if (! $product) {
                    continue;
                }

                $unit = (float) $product->effective_price;
                $line = $unit * (int) $qty;
                $total += $line;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => (int) $qty,
                    'unit_price' => $unit,
                    'line_total' => $line,
                ]);

                $inv = $inventories->get($product->id);
                $inv->update(['quantity_available' => $inv->quantity_available - (int) $qty]);
            }

            $order->update(['total_amount' => $total]);

            Payment::create([
                'order_id' => $order->id,
                'amount' => $total,
                'currency' => 'lkr',
                'method' => 'placeholder',
                'status' => 'Unpaid',
                'reference' => 'PAY-'.Str::upper(Str::random(10)),
            ]);

            $driverLat = isset($data['delivery_lat']) ? (float)$data['delivery_lat'] - 0.045 : null;
            $driverLng = isset($data['delivery_lng']) ? (float)$data['delivery_lng'] - 0.045 : null;

            Delivery::create([
                'order_id' => $order->id,
                'tracking_code' => 'TRK-'.Str::upper(Str::random(10)),
                'status' => 'scheduled',
                'scheduled_at' => now()->addDay(),
                'gps_lat' => $driverLat,
                'gps_lng' => $driverLng,
                'updated_gps_at' => now(),
            ]);

            \Mail::to($order->user->email)->send(new OrderPlacedMail($order));

            return redirect()->route('orders.show', $order)->with('status', 'Order placed successfully. A confirmation email has been sent.');
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order): View
    {
        $this->authorizeView($order);

        $order->load(['user', 'rdcCenter', 'orderItems.product', 'delivery.driver', 'payment']);
        
        $view = 'isdn.orders.show';
        if (auth()->user()?->hasRole('retail_customer')) {
            $view = 'isdn.customer.orders.show';
        }

        return view($view, compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $user = auth()->user();
        if (! $user?->hasAnyRole(['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_staff'])) {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,dispatched,delivered,cancelled'],
        ]);

        $order->update(['status' => $data['status']]);
        \App\Services\NotificationService::sendOrderStatusUpdate($order);
        return back()->with('status', 'Order status updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort(404);
    }

    public function invoice(Order $order): View
    {
        $this->authorizeView($order);

        $order->load(['user', 'rdcCenter', 'orderItems.product', 'payment']);

        return view('isdn.orders.invoice', compact('order'));
    }

    private function authorizeCustomer(): void
    {
        if (auth()->user()?->hasRole('retail_customer') === false) {
            abort(403);
        }
    }

    private function authorizeView(Order $order): void
    {
        $user = auth()->user();
        $role = $user?->primaryRole?->slug;

        if ($user->hasRole('retail_customer') && $order->user_id !== $user->id) {
            abort(403);
        }
        if ($user->hasAnyRole(['rdc_manager', 'rdc_clerk']) && $user->rdc_center_id && $order->rdc_center_id !== $user->rdc_center_id) {
            abort(403);
        }
    }
}
