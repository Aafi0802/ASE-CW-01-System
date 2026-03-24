@extends('layouts.app')

@section('title', 'Live Field Asset Tracking')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto">
    <!-- Header Block -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-xl shadow-slate-200/50 border-l-8 border-l-blue-500">
        <div>
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3 text-[10px] font-black uppercase tracking-widest">
                    <li class="inline-flex items-center">
                        <a href="{{ auth()->user()->hasRole('driver') ? route('driver.dashboard') : (auth()->user()->hasAnyRole(['hq_manager', 'rdc_manager', 'rdc_clerk']) ? route('staff.rdc.dashboard') : route('dashboard')) }}" class="text-slate-400 hover:text-blue-600 transition">
                            Field Ops
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <span class="mx-2 text-slate-300">/</span>
                            <span class="text-slate-600">Unit Tracking</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center">
                <i class="fa-solid fa-satellite-dish text-blue-500 me-3"></i> 
                {{ $delivery->tracking_code }}
            </h1>
            <div class="mt-4 flex flex-wrap gap-2">
                 <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-blue-50 text-blue-700 border border-blue-100 shadow-sm">
                    <i class="fa-solid fa-barcode me-2"></i> TRK-0{{ $delivery->id }}
                 </span>
                 @php
                    $statusColors = [
                        'delivered'  => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'in_transit' => 'bg-amber-50 text-amber-700 border-amber-100',
                        'scheduled'  => 'bg-blue-50 text-blue-700 border-blue-100',
                        'failed'     => 'bg-rose-50 text-rose-700 border-rose-100',
                    ];
                    $color = $statusColors[strtolower($delivery->status)] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                 @endphp
                 <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest {{ $color }} border shadow-sm">
                    {{ str_replace('_', ' ', $delivery->status) }}
                 </span>
            </div>
        </div>
        <div class="flex items-center space-x-4">
             <div class="text-right">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none">Last Ping</p>
                <p class="text-xs font-bold text-slate-800 mt-1 uppercase">{{ $delivery->updated_at->diffForHumans() }}</p>
             </div>
             <div class="h-12 w-12 rounded-xl bg-slate-900 flex items-center justify-center text-white shadow-lg">
                <i class="fa-solid fa-wave-square animate-pulse"></i>
             </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Tracking View -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Map Simulator -> Real Leaflet Map -->
            <div id="tracking-map" class="h-[500px] rounded-2xl shadow-inner border border-slate-200 relative overflow-hidden">
                <div class="absolute inset-0 flex flex-col items-center justify-center bg-slate-50 z-0">
                    <i class="fa-solid fa-circle-notch fa-spin text-blue-500 text-2xl mb-2"></i>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Initializing GPS Grid...</p>
                </div>
            </div>

            <!-- Stop Point Breakdown -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-50">
                    <h3 class="font-black text-slate-800 uppercase text-[11px] tracking-widest"><i class="fa-solid fa-route me-2 text-blue-500"></i> Mission Payload Breakdown</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-[10px] font-black text-slate-500 uppercase tracking-tighter">
                            <tr>
                                <th class="px-6 py-4">Item Catalog</th>
                                <th class="px-6 py-4 text-center">Unit Count</th>
                                <th class="px-6 py-4 text-right">Invoice Value</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($delivery->order->items ?? [] as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-black text-slate-800">{{ $item->product->name }}</p>
                                    <p class="text-[9px] text-slate-400 font-bold tracking-tighter uppercase">SKU: {{ $item->product->sku }}</p>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-slate-100 text-slate-900 border border-slate-200 px-2 py-1 rounded font-black text-xs">{{ $item->quantity }}</span>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-slate-800">
                                    LKR {{ number_format($item->price * $item->quantity, 2) }}
                                </td>
                            </tr>
                            @endforeach
                            <tr class="bg-slate-50/50">
                                <td colspan="2" class="px-6 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-widest">Total Valuation</td>
                                <td class="px-6 py-4 text-right text-lg font-black text-slate-900">LKR {{ number_format($delivery->order->total_amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="space-y-8">
            <!-- Client Card -->
            <div class="bg-slate-900 p-8 rounded-2xl shadow-xl shadow-slate-200 text-white relative overflow-hidden">
                <div class="absolute -top-12 -right-12 h-32 w-32 bg-blue-500/10 rounded-full blur-3xl"></div>
                <h3 class="text-slate-400 font-black text-[10px] uppercase tracking-widest mb-6"><i class="fa-solid fa-user-check me-2 text-blue-400"></i> Command Center</h3>
                
                <div class="flex items-center mb-8 bg-white/5 p-4 rounded-xl border border-white/5">
                     <div class="h-12 w-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-black text-xl mr-4 border-2 border-white/20 shadow-inner">
                        {{ strtoupper(substr($delivery->order->user->name, 0, 1)) }}
                     </div>
                     <div class="overflow-hidden">
                        <p class="font-black text-lg truncate leading-tight">{{ $delivery->order->user->name }}</p>
                        <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mt-1 opacity-70">{{ $delivery->order->user->email }}</p>
                     </div>
                </div>

                <div class="space-y-4">
                     <div class="p-4 bg-white/5 rounded-xl border border-white/10">
                        <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-1">Target Coordinates</p>
                        <p class="font-mono text-[11px] text-blue-300 font-bold overflow-hidden">Lat: {{ $delivery->order->delivery_lat }} | Lng: {{ $delivery->order->delivery_lng }}</p>
                     </div>
                </div>
            </div>

            <!-- Handler Control -->
            @auth
                @if(auth()->user()->hasAnyRole(['driver', 'hq_admin', 'rdc_manager']))
                <div class="bg-white p-8 rounded-2xl shadow-sm border-t-4 border-t-blue-500 border border-slate-100 shadow-xl shadow-slate-200/50">
                    <h3 class="text-slate-900 font-black text-xs uppercase tracking-widest mb-6 flex items-center">
                        <i class="fa-solid fa-gamepad me-2 text-blue-500"></i> Field Protocol Panel
                    </h3>

                    @if($delivery->status !== 'delivered')
                    <form action="{{ route('deliveries.update-status', $delivery) }}" method="POST" class="space-y-6">
                        @csrf @method('PATCH')
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Engage Stage Update</label>
                            <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-300 transition outline-none">
                                <option value="scheduled" {{ strtolower($delivery->status) === 'scheduled' ? 'selected' : '' }}>Scheduled Deployment</option>
                                <option value="in_transit" {{ strtolower($delivery->status) === 'in_transit' ? 'selected' : '' }}>In Transit (Engaged)</option>
                                <option value="delivered" {{ strtolower($delivery->status) === 'delivered' ? 'selected' : '' }}>Mission Complete (Finalized)</option>
                                <option value="failed" {{ strtolower($delivery->status) === 'failed' ? 'selected' : '' }}>Mission Aborted</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full h-12 bg-blue-600 hover:bg-blue-700 text-white font-black uppercase text-[10px] tracking-widest rounded-xl transition shadow-lg shadow-blue-100 transform active:scale-[0.98]">
                           Sync Progress Log
                        </button>
                    </form>

                    <div class="my-8 border-t border-slate-50"></div>

                    <div class="bg-emerald-50/50 p-6 rounded-2xl shadow-inner border border-emerald-100">
                        <h4 class="text-emerald-800 font-black text-[10px] uppercase tracking-widest mb-4 flex items-center">
                            <i class="fa-solid fa-money-bill-transfer me-2"></i> Field Payment Injection
                        </h4>
                        <form action="{{ route('deliveries.confirm-collection', $delivery) }}" method="POST" class="space-y-4">
                            @csrf
                            <select name="collection_method" class="w-full bg-white border border-emerald-200 rounded-xl px-4 py-3 text-xs font-bold text-emerald-800 outline-none">
                                <option value="Cash">Cash Injection</option>
                                <option value="Cheque">Standard Cheque</option>
                            </select>
                            <div class="bg-emerald-600 p-4 rounded-xl text-white text-center shadow-lg">
                                <p class="text-[10px] font-black opacity-75 uppercase tracking-widest leading-none mb-1">Total Valuation</p>
                                <p class="text-xl font-black">LKR {{ number_format($delivery->order->total_amount, 2) }}</p>
                            </div>
                            <button type="submit" class="w-full h-12 bg-slate-900 hover:bg-black text-white font-black uppercase text-[10px] tracking-widest rounded-xl transition shadow-xl shadow-slate-200 transform active:scale-[0.98]">
                                Authorize Handover
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="text-center py-12">
                        <div class="h-20 w-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-6 text-emerald-600 border-4 border-emerald-50">
                            <i class="fa-solid fa-circle-check text-4xl"></i>
                        </div>
                        <h4 class="text-lg font-black text-slate-800 leading-tight">MISSION ARCHIVED</h4>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mt-2">Delivery Cleared & Finalized</p>
                    </div>
                    @endif
                </div>
                @endif
            @endauth
        </div>
    </div>
</div>
@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <style>
        #tracking-map { z-index: 1; }
        .marker-pulse { background: #3b82f6; width: 12px; height: 12px; border-radius: 50%; box-shadow: 0 0 0 rgba(59, 130, 246, 0.4); animation: pulse 2s infinite; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); } 100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); } }
        .leaflet-routing-container { display: none !important; }
    </style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const map = L.map('tracking-map', { scrollWheelZoom: false }).setView([7.4, 81.8], 9);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        let driverMarker = null, customerMarker = null, rdcMarker = null, routingControl = null;

        const customerIcon = L.divIcon({
            html: '<div style="background-color:#0f172a; width:34px; height:34px; border-radius:50%; border:3px solid white; box-shadow:0 0 10px rgba(0,0,0,0.2); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-store text-white" style="font-size:14px;"></i></div>',
            iconSize: [34, 34], className: ''
        });
        const rdcIcon = L.divIcon({
            html: '<div style="background-color:#1e293b; width:40px; height:40px; border-radius:10%; border:3px solid white; box-shadow:0 0 10px rgba(0,0,0,0.2); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-warehouse text-white" style="font-size:18px;"></i></div>',
            iconSize: [40, 40], className: ''
        });
        const driverIcon = L.divIcon({
            html: '<div style="display:flex; flex-direction:column; align-items:center;"><div style="background-color:#3b82f6; width:40px; height:40px; border-radius:50%; border:4px solid white; box-shadow:0 0 15px rgba(59, 130, 246, 0.4); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-truck-fast text-white" style="font-size:18px;"></i></div><div class="marker-pulse" style="margin-top:-8px;"></div></div>',
            iconSize: [40, 50], className: ''
        });

        function fetchTracking() {
            fetch(`/deliveries/{{ $delivery->order_id }}/tracking-data`)
            .then(res => res.json())
            .then(data => {
                const cPos = L.latLng(data.customer.lat, data.customer.lng);
                const dPos = L.latLng(data.driver.lat, data.driver.lng);
                const rPos = L.latLng(data.rdc.lat, data.rdc.lng);

                if (!customerMarker) {
                    customerMarker = L.marker(cPos, {icon: customerIcon}).addTo(map).bindPopup("<b>" + data.customer.label + "</b>");
                }
                if (!rdcMarker) {
                    rdcMarker = L.marker(rPos, {icon: rdcIcon}).addTo(map).bindPopup("<b>Origin Warehouse: " + data.rdc.name + "</b>");
                }

                if (!routingControl) {
                    routingControl = L.Routing.control({
                        waypoints: [rPos, cPos],
                        routeWhileDragging: false,
                        addWaypoints: false,
                        draggableWaypoints: false,
                        fitSelectedRoutes: true,
                        show: false,
                        lineOptions: {
                            styles: [{color: '#3b82f6', opacity: 0.6, weight: 6}]
                        }
                    }).addTo(map);
                }

                if (data.is_in_transit) {
                    if (!driverMarker) {
                        driverMarker = L.marker(dPos, {icon: driverIcon}).addTo(map).bindPopup("<b>Courier in Transit</b>").openPopup();
                    } else {
                        driverMarker.setLatLng(dPos);
                    }
                }
            });
        }

        fetchTracking();
        setInterval(fetchTracking, 7000);
    });
</script>
@endpush
@endsection
