<?php // app/Http/Controllers/Web/Logistics/RouteController.php
namespace App\Http\Controllers\Web\Logistics;

use App\Http\Controllers\Controller;
use App\Models\DeliveryRoute;
use App\Models\Order;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\DeliveryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RouteController extends Controller
{
    public function __construct(protected DeliveryService $deliveryService) {}

    public function index(Request $request): View
    {
        $user = auth()->user();
        $rdcId = $user->rdc_center_id;

        $query = DeliveryRoute::query()->with(['driver', 'vehicle', 'deliveries']);

        // HQ Managers can see everything by default, unless they are specifically bound to an RDC
        if ($rdcId) {
            $query->where('rdc_center_id', $rdcId);
        } elseif (!$user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            // Non-HQ users without an RDC see nothing for security
            $query->whereRaw('1 = 0');
        }

        $query->latest();

        if ($request->date) {
            $query->whereDate('scheduled_date', $request->date);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $routes = $query->paginate(15)->withQueryString();

        return view('logistics.routes.index', compact('routes'));
    }

    public function create(): View
    {
        $rdcId    = auth()->user()->rdc_center_id;
        $drivers  = User::whereHas('roles', fn($q) => $q->where('name', 'driver'))
                        ->where('rdc_center_id', $rdcId)
                        ->where('is_active', true)
                        ->get();
        $vehicles = Vehicle::where('rdc_center_id', $rdcId)
                           ->where('is_active', true)
                           ->get();
        // Confirmed orders not yet assigned to a route
        $orders   = Order::where('rdc_center_id', $rdcId)
                        ->where('status', 'confirmed')
                        ->whereDoesntHave('delivery')
                        ->get();

        return view('logistics.routes.create', compact('drivers', 'vehicles', 'orders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'driver_id'      => 'required|exists:users,id',
            'vehicle_id'     => 'required|exists:vehicles,id',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'order_ids'      => 'required|array|min:1',
            'order_ids.*'    => 'exists:orders,id',
        ]);

        $this->deliveryService->createRoute(
            auth()->user()->rdc_center_id,
            $request->driver_id,
            $request->vehicle_id,
            $request->scheduled_date,
            $request->order_ids
        );

        return redirect()->route('logistics.routes.index')->with('success', "Delivery route successfully orchestrated.");
    }

    public function show(DeliveryRoute $route): View
    {
        if ($route->rdc_center_id !== auth()->user()->rdc_center_id) {
            abort(403);
        }

        $route->load(['driver', 'vehicle', 'deliveries.order.user']);

        return view('logistics.routes.show', compact('route'));
    }

    public function dispatch(DeliveryRoute $route): RedirectResponse
    {
        if ($route->rdc_center_id !== auth()->user()->rdc_center_id) {
            abort(403);
        }

        if ($route->status !== 'draft') {
            return back()->with('error', "Only draft routes can be dispatched.");
        }

        $route->update(['status' => 'in_transit']);
        $route->deliveries()->update(['status' => 'in_transit']);
        $route->deliveries->each(fn($d) => $d->order->update(['status' => 'dispatched']));

        return back()->with('success', "Route #{$route->id} dispatched to driver.");
    }
}
