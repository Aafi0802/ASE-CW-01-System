{{-- resources/views/admin/reports/inventory.blade.php --}}
@extends('layouts.app')

@section('title', 'Network Stock Valuation')

@section('content')
<div class="space-y-8">
    <!-- Header with Aggregation Summary -->
    <div class="bg-slate-900 p-8 rounded-2xl text-white shadow-2xl shadow-slate-200">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight">Global Inventory Ledger</h2>
                <p class="text-slate-400 font-medium uppercase text-xs tracking-widest mt-1">Snapshot: {{ now()->format('d M Y H:i') }}</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Global Asset Value</p>
                <p class="text-4xl font-extrabold text-blue-400 mt-1">LKR {{ number_format($data['total_global_value'], 2) }}</p>
            </div>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 pt-8 border-t border-slate-800">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Skus Handled</p>
                <p class="text-2xl font-bold mt-1 text-white">{{ number_format($data['total_skus']) }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Active Units</p>
                <p class="text-2xl font-bold mt-1 text-white">{{ number_format($data['total_units']) }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-rose-500">Low Stock SKUs</p>
                <p class="text-2xl font-bold mt-1 text-rose-400">{{ number_format($data['global_low_stock_count']) }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-500">Inventory Health</p>
                <p class="text-2xl font-bold mt-1 text-emerald-400">{{ number_format(100 - ($data['global_low_stock_count'] / max(1, $data['total_skus']) * 100), 1) }}%</p>
            </div>
        </div>
    </div>

    <!-- RDC Breakdown -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="font-bold text-slate-900 border-l-4 border-blue-600 pl-3">Regional Inventory Snapshot</h3>
            <span class="text-xs text-slate-500 italic">Sorted by Total Value High to Low</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-slate-100">
                        <th class="px-8 py-5">Distribution Center</th>
                        <th class="px-8 py-5 text-center">Managed products</th>
                        <th class="px-8 py-5 text-center">Low Stock Alert</th>
                        <th class="px-8 py-5 text-center">Out of Stock</th>
                        <th class="px-8 py-5 text-right">Asset Value (LKR)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($data['by_rdc'] as $rdc)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-8 py-6">
                            <p class="font-bold text-slate-900">{{ $rdc['name'] }}</p>
                            <p class="text-[10px] uppercase text-slate-400 font-bold tracking-tighter mt-0.5">{{ $rdc['province'] ?? 'Region-wide' }}</p>
                        </td>
                        <td class="px-8 py-6 text-center font-medium">{{ number_format($rdc['total_products']) }}</td>
                        <td class="px-8 py-6 text-center">
                            @if($rdc['low_stock_count'] > 0)
                                <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 text-[10px] font-bold uppercase ring-1 ring-rose-200 animate-pulse">
                                    {{ $rdc['low_stock_count'] }} ALERTS
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-center">
                             @if($rdc['out_of_stock_count'] > 0)
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-800 text-[10px] font-bold uppercase ring-1 ring-slate-200">
                                    {{ $rdc['out_of_stock_count'] }} HOLES
                                </span>
                            @else
                                <span class="text-emerald-500">No OOS</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-right font-extrabold text-slate-900 border-l border-slate-50">
                            LKR {{ number_format($rdc['total_value'], 2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
