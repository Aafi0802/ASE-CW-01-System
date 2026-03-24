{{-- resources/views/logistics/vehicles/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Fleet Asset Management')

@section('content')
<div class="space-y-6">
    <!-- Action Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl shadow-sm border border-slate-100 shadow-lg shadow-gray-50/50">
        <div>
            <h2 class="text-lg font-black text-slate-900 tracking-tighter uppercase leading-none">Regional Fleet Inventory</h2>
            <p class="text-[10px] text-slate-400 font-bold uppercase mt-2 tracking-widest border-l border-blue-600 pl-3">Monitoring available logistics assets.</p>
        </div>
        <a href="{{ route('logistics.vehicles.create') }}" class="h-10 px-8 bg-blue-600 text-white font-black rounded-lg hover:bg-blue-700 transition shadow-lg shadow-blue-100 text-[10px] uppercase tracking-widest flex items-center justify-center">+ Add New Vehicle</a>
    </div>

    <!-- Vehicles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($vehicles as $vehicle)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden group hover:shadow-2xl transition-all duration-500 relative ring-1 ring-slate-100">
            <div class="p-8 border-b border-gray-50 bg-slate-50/50 flex justify-between items-start">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-slate-900 text-blue-400 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition duration-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-xl font-black text-slate-900 tracking-tighter uppercase leading-none">{{ $vehicle->license_plate }}</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">{{ $vehicle->type }}</p>
                    </div>
                </div>
                <div>
                     @if($vehicle->is_active)
                        <span class="px-2 py-0.5 rounded text-[8px] uppercase font-black bg-emerald-100 text-emerald-700 tracking-widest shadow-sm">Fleet Ready</span>
                     @else
                        <span class="px-2 py-0.5 rounded text-[8px] uppercase font-black bg-slate-100 text-slate-500 tracking-widest shadow-sm">Maintenance / Inactive</span>
                     @endif
                </div>
            </div>
            
            <div class="px-8 py-6 space-y-4 bg-white">
                <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-widest text-slate-500">
                    <span>Capacity (Max)</span>
                    <span class="text-slate-900 font-black">{{ number_format($vehicle->capacity) }} KG</span>
                </div>
                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-blue-600 h-full shadow-inner animate-pulse duration-1000" style="width: 100%"></div>
                </div>
                <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-widest text-slate-500">
                    <span>Engine Type</span>
                    <span class="text-blue-600 font-black">{{ strtoupper($vehicle->type) }}</span>
                </div>
            </div>

            <div class="p-8 border-t border-slate-50 bg-slate-50/20 flex items-center justify-between">
                <div>
                    @if($vehicle->currentRoute)
                        <p class="text-[9px] font-black text-rose-600 uppercase tracking-widest mb-1 underline">Active Engagement</p>
                        <p class="text-[11px] font-bold text-slate-700">#DEL-MANIFEST-{{ $vehicle->currentRoute->id }}</p>
                    @else
                        <p class="text-[9px] font-black text-emerald-600 uppercase tracking-widest mb-1">Fleet Available</p>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-tighter shadow-sm w-fit px-2 rounded-full border border-slate-100">Standby</p>
                    @endif
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('logistics.vehicles.edit', $vehicle) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors border border-transparent hover:border-blue-100" title="Modify Asset">
                         <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 p-20 text-center bg-white rounded-3xl border-2 border-dashed border-slate-200">
             <p class="text-xl font-black text-slate-900 uppercase tracking-widest">Fleet Empty</p>
             <p class="text-xs text-slate-500 mt-2 font-medium">No vehicles registered for this distribution center coordinate.</p>
        </div>
        @endforelse
    </div>

    @if($vehicles->hasPages())
    <div class="p-6 bg-white rounded-xl shadow-sm border border-slate-100">
        {{ $vehicles->links() }}
    </div>
    @endif
</div>
@endsection
