<?php // app/Http/Controllers/Web/Admin/DashboardController.php
namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\InventoryService;
use App\Services\ReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected ReportService $reportService,
        protected InventoryService $inventoryService
    ) {}

    public function index(): View
    {
        $from = now()->startOfMonth();
        $to   = now();

        $salesSummary     = $this->reportService->getSalesSummary($from, $to);
        $inventorySummary = $this->reportService->getInventorySummary();
        $deliveryStats    = $this->reportService->getDeliveryPerformance($from, $to);
        
        $recentOrders     = Order::with(['user', 'rdcCenter'])
                                ->latest()
                                ->take(10)
                                ->get();
        
        // Low stock across all 5 RDCs
        $lowStockAlerts   = $this->inventoryService->getLowStockAlerts()
                                ->take(5);

        return view('admin.dashboard', compact(
            'salesSummary', 
            'inventorySummary', 
            'deliveryStats', 
            'recentOrders', 
            'lowStockAlerts'
        ));
    }
}
