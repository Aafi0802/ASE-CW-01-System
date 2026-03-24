<?php // app/Services/ReportService.php
namespace App\Services;

use App\Models\Delivery;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RdcCenter;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportService
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function getSalesSummary(Carbon $from, Carbon $to, ?int $rdcId = null): array
    {
        $query = Order::whereBetween('created_at', [$from, $to])
            ->where('status', '!=', 'cancelled');

        if ($rdcId) {
            $query->where('rdc_center_id', $rdcId);
        }

        $orders = $query->get();
        $totalRevenue = $orders->sum('total_amount');
        $totalOrders  = $orders->count();

        $topProducts = OrderItem::select('product_id', DB::raw('SUM(line_total) as revenue'))
            ->whereIn('order_id', $orders->pluck('id'))
            ->with('product:id,name')
            ->groupBy('product_id')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        $revenueByRdc = Order::whereBetween('created_at', [$from, $to])
            ->where('status', '!=', 'cancelled')
            ->when($rdcId, fn($q) => $q->where('rdc_center_id', $rdcId))
            ->select('rdc_center_id', DB::raw('SUM(total_amount) as revenue'))
            ->groupBy('rdc_center_id')
            ->with('rdcCenter:id,name')
            ->get();

        $ordersByStatus = $orders->groupBy('status')->map->count();

        return [
            'total_revenue'       => round($totalRevenue, 2),
            'total_orders'        => $totalOrders,
            'average_order_value' => $totalOrders > 0 ? round($totalRevenue / $totalOrders, 2) : 0,
            'top_products'        => $topProducts,
            'revenue_by_rdc'      => $revenueByRdc,
            'orders_by_status'    => $ordersByStatus,
        ];
    }

    public function getInventorySummary(?int $rdcId = null): array
    {
        $rdcs = $rdcId
            ? RdcCenter::where('id', $rdcId)->get()
            : RdcCenter::all();

        $byRdc = $rdcs->map(function ($rdc) {
            $report = $this->inventoryService->getStockReport($rdc->id);
            return [
                'name'            => $rdc->name,
                'province'        => $rdc->province,
                'total_products'  => $report['total_products'],
                'total_value'     => (float) $report['total_value'],
                'low_stock_count' => $report['low_stock_count'],
                'out_of_stock_count' => $report['out_of_stock_count'],
            ];
        });

        $totalSkus = Inventory::when($rdcId, fn($q) => $q->where('rdc_center_id', $rdcId))
            ->distinct('product_id')->count();
        $totalUnits = Inventory::when($rdcId, fn($q) => $q->where('rdc_center_id', $rdcId))
            ->sum('quantity_on_hand');
        $lowStock = Inventory::when($rdcId, fn($q) => $q->where('rdc_center_id', $rdcId))
            ->whereColumn('quantity_available', '<=', 'reorder_level')->count();

        return [
            'by_rdc'                  => $byRdc->toArray(),
            'total_global_value'      => $byRdc->sum('total_value'),
            'total_skus'              => $totalSkus,
            'total_units'             => $totalUnits,
            'global_low_stock_count'  => $lowStock,
        ];
    }

    public function getDeliveryPerformance(Carbon $from, Carbon $to, ?int $rdcId = null): array
    {
        $deliveryQuery = Delivery::whereBetween('created_at', [$from, $to]);
        $routeQuery    = \App\Models\DeliveryRoute::whereBetween('created_at', [$from, $to]);

        if ($rdcId) {
            $deliveryQuery->whereHas('deliveryRoute', fn($q) => $q->where('rdc_center_id', $rdcId));
            $routeQuery->where('rdc_center_id', $rdcId);
        }

        $deliveries = $deliveryQuery->with(['order', 'driver'])->get();
        $total      = $deliveries->count();
        $totalRoutes = $routeQuery->count();

        $delivered = $deliveries->where('status', 'delivered');
        $failed    = $deliveries->where('status', 'failed');
        $inTransit = $deliveries->where('status', 'in_transit');

        $onTime = $delivered->filter(function ($d) {
            if (!$d->delivered_at || !$d->order?->created_at) return false;
            return Carbon::parse($d->order->created_at)->diffInHours($d->delivered_at) <= 48;
        });

        $avgTime = $delivered->filter(fn($d) => $d->delivered_at && $d->order?->created_at)
            ->avg(fn($d) => Carbon::parse($d->order->created_at)->diffInHours($d->delivered_at));

        $driverRankings = $delivered->groupBy('driver_id')
            ->map(function ($group, $driverId) {
                $totalCount = $group->count();
                $onTimeCount = $group->filter(fn($d) => $d->delivered_at && $d->order?->created_at && Carbon::parse($d->order->created_at)->diffInHours($d->delivered_at) <= 48)->count();
                $driver = $group->first()->driver;
                return (object)[
                    'name' => $driver?->name ?? 'Unknown',
                    'rdc_name' => $driver?->rdcCenter?->name ?? 'N/A',
                    'total_deliveries' => $totalCount,
                    'on_time_percentage' => $totalCount > 0 ? ($onTimeCount / $totalCount) * 100 : 0
                ];
            })->sortByDesc('on_time_percentage')->take(5)->values();

        $rdcs = RdcCenter::all();
        $byRdc = $rdcs->map(function($rdc) use ($from, $to) {
            $routes = \App\Models\DeliveryRoute::where('rdc_center_id', $rdc->id)
                ->whereBetween('created_at', [$from, $to])->count();
            $dels = Delivery::whereHas('deliveryRoute', fn($q) => $q->where('rdc_center_id', $rdc->id))
                ->whereBetween('created_at', [$from, $to])->get();
            $deliveredCount = $dels->where('status', 'delivered')->count();
            $failedCount = $dels->where('status', 'failed')->count();
            
            return [
                'name' => $rdc->name,
                'total_routes' => $routes,
                'utilization_rate' => $routes > 0 ? min(100, ($deliveredCount / max(1, $routes * 10)) * 100) : 0, 
                'failure_rate' => $dels->count() > 0 ? ($failedCount / $dels->count()) * 100 : 0
            ];
        });

        return [
            'total_routes'                => $totalRoutes,
            'on_time_percentage'          => $total > 0 ? ($onTime->count() / $total) * 100 : 0,
            'average_delivery_time_hours' => round($avgTime ?? 0, 1),
            'in_transit_count'            => $inTransit->count(),
            'failure_rate'                => $total > 0 ? ($failed->count() / $total) * 100 : 0,
            'driver_rankings'             => $driverRankings,
            'by_rdc'                      => $byRdc
        ];
    }

    public function exportSalesReport(Carbon $from, Carbon $to, ?int $rdcId = null): BinaryFileResponse
    {
        $summary    = $this->getSalesSummary($from, $to, $rdcId);
        $orderItems = OrderItem::whereHas('order', function ($q) use ($from, $to, $rdcId) {
            $q->whereBetween('created_at', [$from, $to])
              ->where('status', '!=', 'cancelled');
            if ($rdcId) $q->where('rdc_center_id', $rdcId);
        })->with(['product:id,name', 'order:id,order_number,created_at,total_amount'])->get();

        $fromStr = $from->format('Y-m-d');
        $toStr   = $to->format('Y-m-d');

        return Excel::download(
            new \App\Exports\SalesReportExport($summary, $orderItems),
            "sales-report-{$fromStr}-{$toStr}.xlsx"
        );
    }
}
