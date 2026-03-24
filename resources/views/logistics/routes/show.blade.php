{{-- resources/views/logistics/routes/show.blade.php --}}
@extends('layouts.app')

@section('title', "Manifest Dossier #DEL-{$route->id}")

@section('content')
<div class="space-y-8">
    <!-- Header with Engagement Stage -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 shadow-lg shadow-gray-50/50 group">
        <div class="flex items-center">
            <div class="h-16 w-16 bg-slate-900 text-white rounded-2xl flex items-center justify-center mr-6 border-4 border-slate-100 shadow-xl transition group-hover:scale-110">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
            </div>
            <div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tighter uppercase leading-none">Manifest #DEL-{{ $route->id }}</h2>
                <div class="flex items-center space-x-3 mt-3">
                   <span class="text-[10px] font-black uppercase text-slate-400 border border-slate-100 px-2 py-0.5 rounded tracking-tighter">Engagement Date: {{ $route->scheduled_date->format('d M Y') }}</span>
                   @php
                        $statusColors = [
                            'draft'      => 'bg-gray-100 text-gray-700',
                            'in_transit' => 'bg-amber-100 text-amber-700',
                            'completed'  => 'bg-emerald-100 text-emerald-700',
                        ];
                        $color = $statusColors[$route->status] ?? 'bg-slate-100 text-slate-700';
                    @endphp
                    <span class="px-3 py-1 rounded-full text-[10px] uppercase font-black {{ $color }} border border-transparent shadow-sm tracking-widest ring-1 ring-slate-100">
                        {{ str_replace('_', ' ', $route->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            @if($route->status === 'draft')
            <form action="{{ route('logistics.routes.dispatch', $route) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="h-12 px-8 bg-black text-white font-black rounded-lg hover:bg-slate-800 transition shadow-lg shadow-gray-200 text-xs uppercase tracking-widest ring-2 ring-black">Engage Handler (Dispatch)</button>
            </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Delivery Stops Manifest -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800 uppercase text-xs tracking-widest">Manifest Stop Detail</h3>
                    <span class="text-[10px] font-black bg-blue-100 text-blue-700 px-2 py-0.5 rounded tracking-tighter">{{ $route->deliveries->count() }} STOPS IN SEQUENCE</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-slate-100">
                                <th class="px-8 py-5 text-center">Seq #</th>
                                <th class="px-8 py-5">Order Reference</th>
                                <th class="px-8 py-5">Outlet Client</th>
                                <th class="px-8 py-5">Delivery Location</th>
                                <th class="px-8 py-5 text-center">Engagement stage</th>
                                <th class="px-8 py-5 text-right font-mono uppercase tracking-widest">LKR Val</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-[13px] text-gray-700">
                            @foreach($route->deliveries->sortBy('stop_sequence') as $delivery)
                            <tr class="hover:bg-slate-50/50 transition border-l-4 border-transparent hover:border-blue-500">
                                <td class="px-8 py-5 text-center">
                                    <span class="h-6 w-6 rounded-full bg-slate-900 text-white font-black flex items-center justify-center text-[10px] border-2 border-slate-100 mx-auto shadow-sm tracking-tighter">#{{ $delivery->stop_sequence }}</span>
                                </td>
                                <td class="px-8 py-5 font-mono font-bold text-slate-900 tracking-tighter uppercase">#{{ $delivery->order->order_number }}</td>
                                <td class="px-8 py-5 font-bold text-slate-800 border-l border-slate-50 pl-8">{{ $delivery->order->user->name }}</td>
                                <td class="px-8 py-5 text-xs text-slate-500 italic max-w-xs truncate" title="{{ $delivery->order->delivery_address }}">{{ $delivery->order->delivery_address }}</td>
                                <td class="px-8 py-5 text-center">
                                    <span class="px-2 py-0.5 rounded text-[9px] uppercase font-black bg-slate-100 text-slate-600 border border-slate-200 tracking-widest">{{ $delivery->status }}</span>
                                </td>
                                <td class="px-8 py-5 text-right font-black text-slate-900 bg-slate-50/30">{{ number_format($delivery->order->total_amount, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-900 text-white font-black">
                                <td colspan="5" class="px-8 py-5 text-right uppercase tracking-widest text-xs opacity-60">Total Manifest Asset Value</td>
                                <td class="px-8 py-5 text-right text-lg tracking-tighter border-l border-white/10 shadow-inner">LKR {{ number_format($route->deliveries->sum(fn($d) => $d->order->total_amount), 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Handler & Asset Sidebar -->
        <div class="space-y-8">
            <!-- Handler Details -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">
                 <h3 class="text-[10px] font-black text-slate-800 uppercase tracking-widest border-b-2 border-slate-900 pb-3 flex items-center">
                    <svg class="h-4 w-4 mr-2 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                    Logistics Handler (Driver)
                 </h3>
                 <div class="flex items-center">
                    <div class="h-12 w-12 rounded-full bg-slate-900 text-white flex items-center justify-center text-lg font-black mr-4 shadow-xl border-2 border-white">{{ strtoupper(substr($route->driver->name, 0, 1)) }}</div>
                    <div>
                        <p class="font-black text-slate-900 uppercase tracking-tighter">{{ $route->driver->name }}</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">{{ $route->driver->email }}</p>
                    </div>
                 </div>
                 <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 text-center">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Scheduled Load</p>
                    <p class="text-2xl font-black text-slate-900 tracking-tighter uppercase">{{ $route->deliveries->count() }} Managed products</p>
                    <p class="text-[10px] font-black text-blue-600 mt-2 uppercase">Authorized by Control</p>
                 </div>
            </div>

            <!-- Asset Details -->
            <div class="bg-slate-900 rounded-2xl shadow-2xl p-8 text-white relative overflow-hidden group">
                 <div class="absolute inset-0 bg-blue-600 opacity-0 group-hover:opacity-10 transition duration-1000"></div>
                 <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-500 border-b border-white/10 pb-4 mb-6">Fleet Asset Summary</h3>
                 <div class="flex items-center space-x-6">
                    <div class="h-14 w-14 bg-white/10 rounded-2xl flex items-center justify-center border border-white/20 group-hover:scale-110 transition duration-500">
                        <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                    </div>
                    <div>
                        <p class="text-xl font-black tracking-tighter uppercase">{{ $route->vehicle->plate_number }}</p>
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mt-1">{{ $route->vehicle->model }}</p>
                    </div>
                 </div>
                 <div class="grid grid-cols-2 gap-4 mt-8">
                    <div class="bg-white/5 p-4 rounded-xl border border-white/10 text-center">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Weight Cap</p>
                        <p class="text-sm font-black text-white mt-1">{{ number_format($route->vehicle->capacity_kg) }} KG</p>
                    </div>
                    <div class="bg-white/5 p-4 rounded-xl border border-white/10 text-center">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Efficiency</p>
                        <p class="text-sm font-black text-white mt-1 uppercase">{{ $route->vehicle->fuel_type }}</p>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</div>
@endsection
