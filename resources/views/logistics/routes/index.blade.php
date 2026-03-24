{{-- resources/views/logistics/routes.index.blade.php --}}
@extends('layouts.app')

@section('title', 'Fleet Coordination & Manifests')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-wrap md:flex-nowrap items-end gap-4 shadow-lg shadow-gray-50/50">
        <form action="{{ route('logistics.routes.index') }}" method="GET" class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="date" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Manifest Date</label>
                <input type="date" name="date" id="date" value="{{ request('date', now()->toDateString()) }}" class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-4 focus:ring-blue-50 focus:border-blue-300 outline-none transition text-sm">
            </div>
            <div>
                <label for="status" class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Fleet Status</label>
                <select name="status" id="status" class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-4 focus:ring-blue-50 focus:border-blue-300 outline-none transition text-sm">
                    <option value="">All Regions Manifests</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Manifested (Draft)</option>
                    <option value="in_transit" {{ request('status') == 'in_transit' ? 'selected' : '' }}>Engaged (In-Transit)</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Cleared (Completed)</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full h-10 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition">Execute Query</button>
            </div>
        </form>
        <div class="flex-shrink-0">
            <a href="{{ route('logistics.routes.create') }}" class="h-10 px-6 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition flex items-center shadow-lg shadow-blue-100">+ Orchestrate Route</a>
        </div>
    </div>

    <!-- Routes Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-gray-100">
                        <th class="px-8 py-5">Manifest Identifier</th>
                        <th class="px-8 py-5">Logistics Handler</th>
                        <th class="px-8 py-5">Fleet Asset</th>
                        <th class="px-8 py-5 text-center">Managed products</th>
                        <th class="px-8 py-5 text-center">Engagement stage</th>
                        <th class="px-8 py-5">Engagement Date</th>
                        <th class="px-8 py-5 text-right font-mono uppercase tracking-widest text-slate-400">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[13px] text-gray-700">
                    @forelse($routes as $route)
                    <tr class="hover:bg-slate-50 transition border-l-4 border-transparent hover:border-blue-500">
                        <td class="px-8 py-5 font-mono font-bold text-slate-800 tracking-tighter">#DEL-MANIFEST-{{ $route->id }}</td>
                        <td class="px-8 py-5">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-slate-100 text-[9px] font-bold text-slate-600 flex items-center justify-center mr-3 border border-slate-200 uppercase">
                                    {{ strtoupper(substr($route->driver->name ?? 'U', 0, 1)) }}
                                </div>
                                <span class="font-bold text-slate-900">{{ $route->driver->name ?? 'Unknown Driver' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                           @if($route->vehicle)
                               <span class="text-xs font-black text-slate-600 bg-slate-100 px-2 py-0.5 rounded border border-slate-200 uppercase">{{ $route->vehicle->license_plate }}</span>
                               <p class="text-[9px] text-slate-400 font-bold uppercase mt-1 tracking-tighter">{{ $route->vehicle->type }}</p>
                           @else
                               <span class="text-xs text-slate-400">No Vehicle Assigned</span>
                           @endif
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded text-[10px] font-black uppercase ring-1 ring-blue-100 tracking-widest">
                                {{ $route->deliveries->count() }} STOPS
                            </span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @php
                                $statusColors = [
                                    'draft'      => 'bg-gray-100 text-gray-700',
                                    'in_transit' => 'bg-amber-100 text-amber-700',
                                    'completed'  => 'bg-emerald-100 text-emerald-700',
                                ];
                                $color = $statusColors[$route->status] ?? 'bg-slate-100 text-slate-700';
                            @endphp
                            <span class="px-2.5 py-1 rounded text-[10px] uppercase font-black {{ $color }} border border-transparent shadow-sm tracking-widest">
                                {{ str_replace('_', ' ', $route->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-slate-500 font-medium">
                            {{ $route->scheduled_date ? $route->scheduled_date->format('d M Y') : 'N/A' }}
                        </td>
                        <td class="px-8 py-5 font-mono">
                            <div class="flex items-center justify-end space-x-3">
                                <a href="{{ route('logistics.routes.show', $route) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors border border-transparent hover:border-blue-100" title="View Manifest Detail">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                @if($route->status === 'draft')
                                <form action="{{ route('logistics.routes.dispatch', $route) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors border border-transparent hover:border-emerald-100" title="Engage Handler">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                         <td colspan="7" class="px-8 py-20 text-center text-slate-400 italic font-medium bg-gray-50/20">No manifests found in local logistics coordination node.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($routes->hasPages())
        <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
            {{ $routes->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
