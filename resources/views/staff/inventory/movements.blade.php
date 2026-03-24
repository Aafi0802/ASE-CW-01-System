{{-- resources/views/staff/inventory/movements.blade.php --}}
@extends('layouts.app')

@section('title', "Movement History: {$inventory->product->name}")

@section('content')
<div class="space-y-8">
    <!-- Header with Product Summary -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-lg shadow-gray-50/50">
        <div class="flex items-center">
            <div class="h-14 w-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mr-6 border border-indigo-100 shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
            <div>
                <h2 class="text-xl font-black text-slate-900 tracking-tighter uppercase">{{ $inventory->product->name }}</h2>
                <div class="flex items-center space-x-4 mt-1.5">
                    <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded font-mono font-bold border border-slate-200 uppercase tracking-tighter">SKU: {{ $inventory->product->sku }}</span>
                    <span class="text-[10px] bg-blue-50 text-blue-700 px-2 py-0.5 rounded font-black uppercase tracking-widest">{{ $inventory->product->category->name }}</span>
                </div>
            </div>
        </div>
        <div class="flex items-center space-x-8 px-8 py-4 bg-slate-50 rounded-2xl border border-slate-100 ring-1 ring-slate-200">
             <div class="text-center">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">On-Hand Assets</p>
                <p class="text-3xl font-black text-slate-900 line-height-tight tracking-tighter">{{ number_format($inventory->quantity_available) }}</p>
             </div>
             <div class="h-10 w-px bg-slate-200"></div>
             <div class="text-center">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Trace Events</p>
                <p class="text-3xl font-black text-indigo-600 line-height-tight tracking-tighter">{{ $movements->total() }}</p>
             </div>
        </div>
    </div>

    <!-- Movement Ledger -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800 uppercase text-xs tracking-widest">Historical Transaction Trace</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-gray-100">
                        <th class="px-8 py-5">Occurred At</th>
                        <th class="px-8 py-5">Officer Handled</th>
                        <th class="px-8 py-5 text-center">Reference Type</th>
                        <th class="px-8 py-5 text-right font-mono">Qty change</th>
                        <th class="px-8 py-5 text-right font-mono">Running Balance</th>
                        <th class="px-8 py-5">Audit Notes / Narrative</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[13px] text-gray-700">
                    @forelse($movements as $mov)
                    <tr class="hover:bg-slate-50 transition-colors border-l-4 border-transparent hover:border-indigo-500">
                        <td class="px-8 py-5 font-medium text-slate-500">{{ $mov->created_at->format('d M Y H:i:s') }}</td>
                        <td class="px-8 py-5">
                            <div class="flex items-center">
                                <span class="h-6 w-6 rounded-full bg-slate-100 text-[9px] font-bold text-slate-600 flex items-center justify-center mr-2 border border-slate-200">{{ strtoupper(substr($mov->user->name ?? 'SYS', 0, 1)) }}</span>
                                <span class="font-bold text-slate-800 tracking-tight">{{ $mov->user->name ?? 'System' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @php
                                $typeColors = [
                                    'SALE'       => 'bg-blue-100 text-blue-700',
                                    'ADJUSTMENT' => 'bg-amber-100 text-amber-700',
                                    'RETURN'     => 'bg-emerald-100 text-emerald-700',
                                    'TRANSFER'   => 'bg-purple-100 text-purple-700',
                                    'PURCHASE'   => 'bg-green-100 text-green-700',
                                ];
                                $color = $typeColors[strtoupper($mov->reference_type)] ?? 'bg-slate-100 text-slate-700';
                            @endphp
                            <span class="px-2 py-0.5 rounded text-[10px] uppercase font-black {{ $color }} tracking-tighter border border-transparent shadow-sm">
                                {{ $mov->reference_type }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right font-black {{ $mov->quantity_delta > 0 ? 'text-emerald-600 bg-emerald-50/20' : 'text-rose-600 bg-rose-50/20' }}">
                            {{ $mov->quantity_delta > 0 ? '+' : '' }}{{ number_format($mov->quantity_delta) }}
                        </td>
                        <td class="px-8 py-5 text-right font-bold text-slate-900 border-l border-slate-50">
                            {{ number_format($mov->quantity_after) }}
                        </td>
                        <td class="px-8 py-5 text-slate-500 italic text-xs max-w-xs truncate" title="{{ $mov->description }}">{{ $mov->description }}</td>
                    </tr>
                    @empty
                    <tr>
                         <td colspan="6" class="px-8 py-20 text-center text-slate-400 italic bg-gray-50/20">No historical movements tracked for this asset.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($movements->hasPages())
        <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
            {{ $movements->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
