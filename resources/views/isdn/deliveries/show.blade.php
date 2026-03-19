@extends('layouts.isdn')

@section('content')
<div class="row g-4 mt-2">
    <div class="col-lg-12">
        <div class="p-4 rounded-4 bg-white shadow-sm border-start border-4 border-info mb-4 d-flex justify-content-between align-items-center">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item small"><a href="{{ route('deliveries.index') }}" class="text-secondary text-decoration-none">Operations</a></li>
                        <li class="breadcrumb-item small active" aria-current="page">{{ $delivery->tracking_code }}</li>
                    </ol>
                </nav>
                <h2 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-satellite-dish text-info me-2"></i> Tracking Logistics: {{ $delivery->tracking_code }}
                </h2>
                <div class="mt-2">
                    <span class="badge rounded-pill border border-2 px-3 py-2 
                        @if($delivery->status == 'Delivered') border-success bg-success bg-opacity-10 text-success @else border-info bg-info bg-opacity-10 text-info @endif">
                        {{ $delivery->status }}
                    </span>
                    <span class="ms-3 text-muted small"><i class="fa-regular fa-clock me-1"></i> Updated {{ $delivery->updated_at->format('M d, Y | H:i') }}</span>
                </div>
            </div>
            <a href="{{ route('orders.show', $delivery->order) }}" class="btn btn-outline-info rounded-pill px-4 fw-bold">
                <i class="fa-solid fa-file-invoice-dollar me-2"></i> View Related Order Details
            </a>
        </div>
    </div>

    <!-- Active Map Widget -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
             <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-indigo-900">Live Agent Geo-Tracking Pipeline</h5>
                <div id="distance-display" class="badge rounded-pill bg-info px-3 py-2 fw-bold text-white shadow-sm" style="font-size: 0.8rem;">Pinging agent sensor...</div>
            </div>
            <div id="tracking-map" style="width: 100%; height: 600px; background-color: #f1f5f9; z-index: 1;"></div>
            <div class="card-footer bg-light p-4 border-0 d-flex justify-content-between align-items-center">
                <div class="small text-muted"><i class="fa-solid fa-info-circle me-1"></i> Data automatically refreshes every 5 seconds for precision logistics.</div>
                <button class="btn btn-sm btn-light border fw-bold text-info shadow-none" onclick="window.location.reload();">Manual Reset</button>
            </div>
        </div>
    </div>

    <!-- Agent & Destination Sidebar -->
    <div class="col-lg-4">
        <!-- Agent Statistics Card -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden p-4">
            <h6 class="fw-bold text-muted small mb-4 text-uppercase"><i class="fa-solid fa-id-card-clip me-2"></i> Delivery Personnel</h6>
            <div class="d-flex align-items-center mb-4">
                <div class="bg-indigo-100 p-3 rounded-circle me-3" style="background: var(--primary-light); color: var(--primary-brand);">
                    <i class="fa-solid fa-user-ninja fs-3"></i>
                </div>
                <div>
                    <div class="fw-bold text-dark h5 mb-0">{{ $delivery->driver->name ?? 'Unallocated' }}</div>
                    <div class="text-muted small">Assigned Fleet Agent</div>
                </div>
            </div>
            @if($delivery->driver)
                <div class="grid grid-cols-2 gap-3 mb-0">
                    <div class="bg-light p-3 rounded-3 mb-2">
                        <div class="text-muted small fw-bold text-uppercase">Vehicle Tracked</div>
                        <div class="fw-bold text-indigo-900">ISDN-FL-{{ $delivery->id + 100 }}</div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Destination Information -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden p-4 bg-dark text-white">
            <h6 class="fw-bold text-white-50 small mb-4 text-uppercase"><i class="fa-solid fa-location-crosshairs me-2"></i> Final Point of Delivery</h6>
            <div class="d-flex align-items-center mb-3">
                 <div class="bg-white bg-opacity-10 text-white p-3 rounded-circle me-3 border border-white border-opacity-25">
                    <i class="fa-solid fa-house-chimney fs-4"></i>
                </div>
                <div>
                     <div class="fw-bold text-white mb-0 fs-5 text-indigo-50">{{ $delivery->order->user->name }}</div>
                     <div class="text-white-50 small mb-0">{{ $delivery->order->user->email }}</div>
                </div>
            </div>
            <div class="fw-bold text-white-50 mb-1 small mt-2">GEO-COORDINATES:</div>
            <div class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 p-3 w-100 text-start" style="font-family: monospace;">
                Lat: {{ $delivery->order->delivery_lat }}<br>
                Lng: {{ $delivery->order->delivery_lng }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const map = L.map('tracking-map').setView([0, 0], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        let driverMarker = null;
        let customerMarker = null;
        let routeLine = null;

        const customerIcon = L.divIcon({
            html: '<div style="background-color:#4f46e5; width:30px; height:30px; border-radius:50%; border:3px solid white; box-shadow:0 0 10px rgba(0,0,0,0.2); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-house text-white" style="font-size:12px;"></i></div>',
            iconSize: [30, 30], className: ''
        });
        const driverIcon = L.divIcon({
            html: '<div style="background-color:#ef4444; width:36px; height:36px; border-radius:50%; border:3px solid white; box-shadow:0 0 15px rgba(239, 68, 68, 0.4); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-motorcycle text-white" style="font-size:16px;"></i></div>',
            iconSize: [36, 36], className: ''
        });

        function fetchTracking() {
            fetch(`/deliveries/{{ $delivery->order_id }}/tracking-data`, {
                headers: { 'ngrok-skip-browser-warning': 'true' }
            })
            .then(res => res.json())
            .then(data => {
                if (!data.customer || !data.driver) return;

                const cPos = [parseFloat(data.customer.lat), parseFloat(data.customer.lng)];
                const dPos = [parseFloat(data.driver.lat), parseFloat(data.driver.lng)];

                if (!customerMarker) customerMarker = L.marker(cPos, {icon: customerIcon}).addTo(map);
                if (!driverMarker) driverMarker = L.marker(dPos, {icon: driverIcon}).addTo(map);
                else driverMarker.setLatLng(dPos);

                if (routeLine) map.removeLayer(routeLine);
                routeLine = L.polyline([cPos, dPos], {color: '#4f46e5', dashArray: '5, 10', weight: 4, opacity: 0.6}).addTo(map);

                const bounds = L.latLngBounds([cPos, dPos]);
                map.fitBounds(bounds, {padding: [100, 100]});

                const distKm = map.distance(cPos, dPos) / 1000;
                const distDisp = document.getElementById('distance-display');
                if (distDisp) {
                    distDisp.innerHTML = `<i class="fa-solid fa-route me-1"></i> Fleet Agent is ${distKm.toFixed(1)} km from Destination Point`;
                }
            });
        }

        fetchTracking();
        setInterval(fetchTracking, 5000);
    });
</script>
@endpush
