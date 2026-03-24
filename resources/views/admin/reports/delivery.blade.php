{{-- resources/views/admin/reports/delivery.blade.php --}}
@extends('layouts.app')

@section('title', 'Logistics Performance Insights')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div>
           <h2 class="text-lg font-bold text-slate-800 tracking-tight">Fleet Success Dashboard</h2>
           <p class="text-xs text-slate-500 font-medium uppercase tracking-widest mt-1">Period: {{ request('date_from') }} to {{ request('date_to') }}</p>
        </div>
        <div class="flex items-center space-x-3 text-xs bg-slate-50 border border-slate-200 p-2 rounded-lg">
           <span class="font-bold text-slate-800 uppercase tracking-tighter border-r border-slate-200 pr-3">Summary Metrics</span>
           <span class="text-emerald-700 font-bold px-2 py-0.5 rounded-full bg-emerald-50">On-Time Success: {{ number_format($data['on_time_percentage'], 1) }}%</span>
        </div>
    </div>

    <!-- KPI Row -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center shadow-lg shadow-gray-50/50 group hover:border-blue-400 transition-colors">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl mr-4 group-hover:bg-blue-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Total Routes</p>
                <p class="text-2xl font-black text-slate-900">{{ number_format($data['total_routes']) }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center shadow-lg shadow-gray-50/50 group hover:border-emerald-400 transition-colors">
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl mr-4 group-hover:bg-emerald-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Avg. T-Time</p>
                <p class="text-2xl font-black text-slate-900">{{ number_format($data['average_delivery_time_hours'], 1) }}h</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center shadow-lg shadow-gray-50/50 group hover:border-amber-400 transition-colors">
            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl mr-4 group-hover:bg-amber-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">In-Transit</p>
                <p class="text-2xl font-black text-slate-900">{{ number_format($data['in_transit_count']) }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center shadow-lg shadow-gray-50/50 group hover:border-rose-400 transition-colors">
            <div class="p-3 bg-rose-50 text-rose-600 rounded-xl mr-4 group-hover:bg-rose-600 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Fail Rate %</p>
                <p class="text-2xl font-black text-slate-900">{{ number_format($data['failure_rate'], 1) }}%</p>
            </div>
        </div>
    </div>

    <!-- Performance Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Driver Leaderboard -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center bg-slate-50/50">
                <div class="w-2 h-6 bg-blue-600 rounded-full mr-3"></div>
                <h3 class="font-bold text-slate-800">Top 5 Logistics Personnel (by Rating/Success)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-slate-100">
                            <th class="px-6 py-4">Driver Name</th>
                            <th class="px-6 py-4 text-center">RDC Center</th>
                            <th class="px-6 py-4 text-center">Deliveries</th>
                            <th class="px-6 py-4 text-right">Success Rate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($data['driver_rankings'] as $driver)
                        <tr class="hover:bg-blue-50/20 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-slate-200 text-slate-600 font-bold flex items-center justify-center text-[10px] mr-3">{{ strtoupper(substr($driver->name, 0, 1)) }}</div>
                                    <span class="font-bold text-slate-900">{{ $driver->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-xs uppercase font-medium text-slate-500">{{ $driver->rdc_name }}</td>
                            <td class="px-6 py-4 text-center">{{ number_format($driver->total_deliveries) }}</td>
                            <td class="px-6 py-4 text-right pr-6">
                                <div class="flex items-center justify-end">
                                    <span class="font-bold mr-3 text-emerald-600">{{ number_format($driver->on_time_percentage, 1) }}%</span>
                                    <div class="w-16 bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                        <div class="bg-emerald-500 h-full" style="width: {{ $driver->on_time_percentage }}%"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400 italic">No logistics performance data available.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RDC Delivery Load -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center bg-slate-50/50 font-bold text-slate-800">
                <svg class="w-5 h-5 mr-2 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path></svg>
                RDC Load Efficiency
            </div>
            <div class="p-6 space-y-6">
                @foreach($data['by_rdc'] as $rdc)
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs font-bold uppercase tracking-widest text-slate-500">
                        <span>{{ $rdc['name'] }}</span>
                        <span class="text-slate-900">{{ number_format($rdc['utilization_rate'], 1) }}% Load</span>
                    </div>
                    <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden ring-1 ring-slate-100">
                        @php
                            $utilColor = $rdc['utilization_rate'] > 90 ? 'bg-rose-500' : ($rdc['utilization_rate'] > 70 ? 'bg-amber-500' : 'bg-emerald-500');
                        @endphp
                        <div class="h-full {{ $utilColor }} shadow-inner transition-all duration-1000" style="width: {{ $rdc['utilization_rate'] }}%"></div>
                    </div>
                    <div class="flex justify-between text-[10px] text-slate-400">
                        <span>Routes: {{ $rdc['total_routes'] }}</span>
                        <span>Avg Fail: {{ number_format($rdc['failure_rate'] ?? 0, 1) }}%</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
