{{-- resources/views/staff/transfers/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Inter-DC Stock Coordination')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-wrap md:flex-nowrap items-end gap-4 shadow-lg shadow-gray-50/50">
        <form action="{{ route('staff.transfers.index') }}" method="GET" class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="direction" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Transfer Flow</label>
                <select name="direction" id="direction" class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-4 focus:ring-blue-50 focus:border-blue-300 outline-none transition text-sm">
                    <option value="">Full Network Visibility</option>
                    <option value="inbound" {{ request('direction') == 'inbound' ? 'selected' : '' }}>Inbound to Our Region</option>
                    <option value="outbound" {{ request('direction') == 'outbound' ? 'selected' : '' }}>Outbound from Our Region</option>
                </select>
            </div>
            <div>
                <label for="status" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Coordination Stage</label>
                <select name="status" id="status" class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-4 focus:ring-blue-50 focus:border-blue-300 outline-none transition text-sm">
                    <option value="">All Active Transfers</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Awaiting Approval</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Inventory Reserved</option>
                    <option value="dispatched" {{ request('status') == 'dispatched' ? 'selected' : '' }}>In-Transit Logistics</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Closed / Received</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full h-10 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition">Execute Query</button>
            </div>
        </form>
        <div class="flex-shrink-0">
            <a href="{{ route('staff.transfers.create') }}" class="h-10 px-6 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition flex items-center shadow-lg shadow-blue-100">+ Request Transfer</a>
        </div>
    </div>

    <!-- Transfers Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-gray-100">
                        <th class="px-8 py-5">Flow Narrative</th>
                        <th class="px-8 py-5">From Origin</th>
                        <th class="px-8 py-5 text-center">To Destination</th>
                        <th class="px-8 py-5 text-center">Managed products</th>
                        <th class="px-8 py-5 text-center">Current stage</th>
                        <th class="px-8 py-5">Requested At</th>
                        <th class="px-8 py-5 text-right font-mono">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[13px] text-gray-700">
                    @forelse($transfers as $transfer)
                    <tr class="hover:bg-slate-50 transition border-l-4 border-transparent hover:border-blue-500">
                        <td class="px-8 py-5">
                            @if($transfer->to_rdc_id === auth()->user()->rdc_center_id)
                                <div class="flex items-center text-emerald-600 font-black text-[10px] uppercase tracking-tighter">
                                    <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"></path></svg>
                                    Inbound Asset Flow
                                </div>
                            @else
                                <div class="flex items-center text-blue-600 font-black text-[10px] uppercase tracking-tighter">
                                    <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"></path></svg>
                                    Outbound Asset Flow
                                </div>
                            @endif
                        </td>
                        <td class="px-8 py-5 font-bold text-slate-900 border-l border-slate-50 pl-8">{{ $transfer->fromRdc->name }}</td>
                        <td class="px-8 py-5 text-center font-bold text-slate-800">{{ $transfer->toRdc->name }}</td>
                        <td class="px-8 py-5 text-center">
                            <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-[10px] font-black uppercase ring-1 ring-blue-100 tracking-widest">
                                {{ $transfer->items->count() }} LINES
                            </span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @php
                                $statusColors = [
                                    'pending'    => 'bg-gray-100 text-gray-700',
                                    'approved'   => 'bg-blue-100 text-blue-700',
                                    'dispatched' => 'bg-amber-100 text-amber-700',
                                    'completed'  => 'bg-emerald-100 text-emerald-700',
                                ];
                                $color = $statusColors[$transfer->status] ?? 'bg-slate-100 text-slate-700';
                            @endphp
                            <span class="px-2.5 py-1 rounded text-[10px] uppercase font-black {{ $color }} border border-transparent shadow-sm tracking-widest">
                                {{ $transfer->status }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-slate-500 font-medium">
                            {{ $transfer->created_at->format('d M H:i') }}
                        </td>
                        <td class="px-8 py-5 font-mono">
                            <div class="flex items-center justify-end space-x-3">
                                <a href="{{ route('staff.transfers.show', $transfer) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors border border-transparent hover:border-blue-100" title="View Dossier">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                         <td colspan="7" class="px-8 py-20 text-center text-slate-400 italic font-medium bg-gray-50/20">No stock transfers found in this coordination node.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transfers->hasPages())
        <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
            {{ $transfers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
