<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Order;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $recentOrders = Order::query()
            ->with(['user', 'rdcCenter'])
            ->latest()
            ->take(10)
            ->get();

        $lowStock = Inventory::query()
            ->with(['product', 'rdcCenter'])
            ->whereColumn('quantity', '<=', 'reorder_level')
            ->latest()
            ->take(10)
            ->get();

        $kpis = [
            'orders_30d' => Order::query()->where('created_at', '>=', now()->subDays(30))->count(),
            'sales_30d' => (float) Order::query()->where('created_at', '>=', now()->subDays(30))->sum('total_amount'),
            'low_stock' => Inventory::query()->whereColumn('quantity', '<=', 'reorder_level')->count(),
            'deliveries_pending' => Order::query()->whereIn('status', ['Pending', 'Confirmed', 'Shipped'])->count(),
        ];

        $salesRows = Order::query()
            ->selectRaw('DATE(created_at) as d, SUM(total_amount) as total')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('d')
            ->orderBy('d')
            ->get();

        $salesByDay = [
            'labels' => $salesRows->pluck('d')->map(fn ($d) => (string) $d)->all(),
            'values' => $salesRows->pluck('total')->map(fn ($t) => (float) $t)->all(),
        ];

        return view('isdn.dashboard', compact('recentOrders', 'lowStock', 'kpis', 'salesByDay'));
    }
}
