{{-- resources/views/staff/transfers/show.blade.php --}}
@extends('layouts.app')

@section('title', "Transfer Dossier #ST-{$transfer->id}")

@section('content')
<div class="space-y-8">
    <!-- Header with Dynamic Coordination Status -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 shadow-lg shadow-gray-50/50 group">
        <div class="flex items-center">
            <div class="h-16 w-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mr-6 border border-blue-100 shadow-sm transition group-hover:scale-110">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            </div>
            <div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tighter uppercase tracking-widest leading-none">Stock Transfer #ST-{{ $transfer->id }}</h2>
                <div class="flex items-center space-x-3 mt-3">
                   <span class="text-[10px] font-black uppercase text-slate-400 border border-slate-200 px-2 py-0.5 rounded tracking-tighter">Coordination ID: {{ $transfer->id }}</span>
                   @php
                        $statusColors = [
                            'pending'    => 'bg-gray-100 text-gray-700',
                            'approved'   => 'bg-blue-100 text-blue-700',
                            'dispatched' => 'bg-amber-100 text-amber-700',
                            'completed'  => 'bg-emerald-100 text-emerald-700',
                        ];
                        $color = $statusColors[$transfer->status] ?? 'bg-slate-100 text-slate-700';
                    @endphp
                    <span class="px-3 py-1 rounded-full text-[10px] uppercase font-black {{ $color }} border border-transparent shadow-sm tracking-widest ring-1 ring-slate-100">
                        {{ $transfer->status }}
                    </span>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            @can('approve', $transfer)
            <form action="{{ route('staff.transfers.approve', $transfer) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="h-12 px-8 bg-blue-600 text-white font-black rounded-lg hover:bg-blue-700 transition shadow-lg shadow-blue-100 text-xs uppercase tracking-widest border-2 border-blue-600">Approve & Reserve</button>
            </form>
            @endcan

            @can('dispatch', $transfer)
            <form action="{{ route('staff.transfers.dispatch', $transfer) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="h-12 px-8 bg-amber-600 text-white font-black rounded-lg hover:bg-amber-700 transition shadow-lg shadow-amber-100 text-xs uppercase tracking-widest">Commit Dispatch</button>
            </form>
            @endcan

            @can('receive', $transfer)
            <form action="{{ route('staff.transfers.receive', $transfer) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="h-12 px-8 bg-emerald-600 text-white font-black rounded-lg hover:bg-emerald-700 transition shadow-lg shadow-emerald-100 text-xs uppercase tracking-widest">Acknowledge Receipt</button>
            </form>
            @endcan
        </div>
    </div>

    <!-- Details Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Asset List -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800 uppercase text-xs tracking-widest">Coordination Asset Detail</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-slate-100">
                                <th class="px-8 py-5">Product SKU</th>
                                <th class="px-8 py-5">Managed product</th>
                                <th class="px-8 py-5 text-center">Qty Request</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-[13px] text-gray-700">
                            @foreach($transfer->items as $item)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-8 py-5 font-mono text-xs text-slate-400 font-bold uppercase tracking-tighter">{{ $item->product->sku }}</td>
                                <td class="px-8 py-5 font-bold text-slate-900 border-l border-slate-50 pl-8 leading-relaxed">{{ $item->product->name }}</td>
                                <td class="px-8 py-5 text-center font-black text-blue-600 bg-blue-50/20 shadow-inner">{{ $item->quantity_requested }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Audit Rationale -->
            <div class="bg-indigo-900 rounded-2xl p-8 text-white shadow-xl shadow-indigo-100 relative overflow-hidden group">
                 <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:scale-125 transition duration-1000">
                     <svg class="h-24 w-24" fill="currentColor" viewBox="0 0 20 20"><path d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"></path></svg>
                 </div>
                 <h3 class="text-xs font-black uppercase tracking-widest text-indigo-400 mb-6">Staff Rationale & Notes</h3>
                 <p class="text-lg font-bold leading-relaxed max-w-xl italic">"{{ $transfer->notes ?: 'No additional rationale provided.' }}"</p>
                 <div class="mt-8 flex items-center space-x-3 bg-white/5 p-4 rounded-xl border border-white/10">
                     <div class="h-8 w-8 rounded bg-white text-indigo-900 font-black flex items-center justify-center text-xs">{{ strtoupper(substr($transfer->requestedBy->name, 0, 1)) }}</div>
                     <div>
                         <p class="text-[10px] font-black uppercase tracking-widest text-indigo-300">Initiated By</p>
                         <p class="text-sm font-bold text-white">{{ $transfer->requestedBy->name }}</p>
                     </div>
                 </div>
            </div>
        </div>

        <!-- Coordination Flow Sidebar -->
        <div class="space-y-8">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-8">
                 <h3 class="text-[10px] font-black text-slate-800 uppercase tracking-widest border-b-2 border-slate-900 pb-3">Flow Coordination</h3>
                 
                 <div class="space-y-12 relative before:absolute before:top-2 before:bottom-2 before:left-6 before:w-px before:bg-slate-200">
                    <!-- Origin -->
                    <div class="relative pl-14">
                        <div class="absolute left-0 top-0 h-12 w-12 rounded-2xl bg-slate-900 text-white flex items-center justify-center border-4 border-white shadow-xl">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Origin Source</p>
                        <p class="text-lg font-black text-slate-900 tracking-tighter leading-none mt-1">{{ $transfer->fromRdc->name }}</p>
                        <p class="text-[10px] text-slate-500 font-bold uppercase mt-1">{{ $transfer->fromRdc->province }}</p>
                    </div>

                    <!-- Flow Vector -->
                    <div class="border-y border-slate-50 py-4 ml-6 shadow-inner bg-slate-50/50 rounded-xl">
                         <div class="flex items-center justify-center space-x-3 text-blue-600 animate-pulse">
                             <div class="h-1 w-8 bg-blue-200 rounded-full"></div>
                             <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"></path></svg>
                             <div class="h-1 w-8 bg-blue-200 rounded-full"></div>
                         </div>
                    </div>

                    <!-- Destination -->
                    <div class="relative pl-14">
                        <div class="absolute left-0 top-0 h-12 w-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center border-4 border-white shadow-xl">
                             <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Recipient Destination</p>
                        <p class="text-lg font-black text-slate-900 tracking-tighter leading-none mt-1">{{ $transfer->toRdc->name }}</p>
                        <p class="text-[10px] text-slate-500 font-bold uppercase mt-1 font-mono tracking-tighter shadow-sm bg-blue-50 px-2 py-0.5 rounded border border-blue-100/50">{{ $transfer->toRdc->province }}</p>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</div>
@endsection
