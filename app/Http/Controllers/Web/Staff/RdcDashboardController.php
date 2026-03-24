<?php // app/Http/Controllers/Web/Staff/RdcDashboardController.php
namespace App\Http\Controllers\Web\Staff;

use App\Http\Controllers\Controller;
use App\Models\DeliveryRoute;
use App\Models\Order;
use App\Services\InventoryService;
use App\Services\ReportService;
use Illuminate\View\View;

class RdcDashboardController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected ReportService $reportService
    ) {}

    public function index(): View
    {
        $rdcId = auth()->user()->rdc_center_id;

        $todayOrders   = Order::where('rdc_center_id', $rdcId)
                            ->whereDate('created_at', today())
                            ->count();
        
        $pendingOrders = Order::where('rdc_center_id', $rdcId)
                            ->where('status', 'pending')
                            ->count();

        $lowStock      = $this->inventoryService->getLowStockAlerts($rdcId)
                            ->take(5);

        $activeRoutes  = DeliveryRoute::where('rdc_center_id', $rdcId)
                            ->whereDate('scheduled_date', today())
                            ->with(['driver', 'deliveries'])
                            ->get();

        $recentOrders  = Order::where('rdc_center_id', $rdcId)
                            ->with('user')
                            ->latest()
                            ->take(8)
                            ->get();

        return view('staff.rdc.dashboard', compact(
            'todayOrders', 
            'pendingOrders', 
            'lowStock', 
            'activeRoutes', 
            'recentOrders'
        ));
    }
}
