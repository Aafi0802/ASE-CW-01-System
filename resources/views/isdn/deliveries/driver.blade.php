@extends('layouts.app')

@section('title', 'Field Operations Manifest')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Active Delivery assignments</h1>
        <div class="px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm border border-blue-200">
            Field Mode Active
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden shadow-xl shadow-slate-200/50">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-black tracking-widest border-b border-slate-100">
                        <th class="px-8 py-5">Tracking Code</th>
                        <th class="px-8 py-5">Internal Order</th>
                        <th class="px-8 py-5">Recipient Location</th>
                        <th class="px-8 py-5 text-center">Scheduled Deployment</th>
                        <th class="px-8 py-5 text-center">Protocol Status</th>
                        <th class="px-8 py-5 text-right uppercase font-mono text-slate-400">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @forelse($deliveries as $delivery)
                    <tr class="hover:bg-slate-50/80 transition border-l-4 border-transparent hover:border-blue-500 group">
                        <td class="px-8 py-5">
                            <div class="flex items-center">
                                <div class="bg-blue-600 w-3 h-3 rounded-full mr-3 group-hover:scale-125 transition"></div>
                                <span class="font-mono font-black text-slate-900 tracking-tighter">{{ $delivery->tracking_code ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5 font-bold text-slate-600">
                           #{{ $delivery->order->order_number }}
                        </td>
                        <td class="px-8 py-5">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-lg bg-slate-100 flex items-center justify-center mr-3 text-slate-500 border border-slate-200">
                                    <i class="fa-solid fa-house-chimney text-[10px]"></i>
                                </div>
                                <div>
                                    <p class="font-black text-slate-900 mb-0 leading-none">{{ $delivery->order->user->name }}</p>
                                    <p class="text-[9px] text-slate-400 font-bold uppercase mt-1 tracking-tighter">Verified Client</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-center text-slate-500 font-bold">
                            {{ $delivery->created_at->format('d M Y') }}
                            <span class="block text-[9px] text-slate-400 font-black tracking-widest mt-0.5">EST. WINDOW</span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @php
                                $statusColors = [
                                    'scheduled'  => 'bg-blue-50 text-blue-700 border-blue-100',
                                    'in_transit' => 'bg-amber-50 text-amber-700 border-amber-100',
                                    'delivered'  => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                    'failed'     => 'bg-rose-50 text-rose-700 border-rose-100',
                                ];
                                $color = $statusColors[strtolower($delivery->status)] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[10px] uppercase font-black {{ $color }} border shadow-sm tracking-widest">
                                {{ str_replace('_', ' ', $delivery->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <a href="{{ route('deliveries.show', $delivery) }}" class="inline-flex items-center px-4 py-2 bg-slate-900 text-white rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition shadow-lg shadow-slate-200 group-hover:translate-x-[-4px]">
                                <i class="fa-solid fa-up-right-from-square me-2"></i> Engage
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-24 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="bg-slate-50 p-6 rounded-full mb-4 border border-slate-100">
                                    <i class="fa-solid fa-truck-ramp-box text-slate-300 fs-1"></i>
                                </div>
                                <p class="text-slate-400 font-bold italic">No active missions assigned to your field profile at this time.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
