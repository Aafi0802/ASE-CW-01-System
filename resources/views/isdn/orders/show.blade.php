@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Order {{ $order->order_number }}</h1>
            <div class="text-muted">Status: {{ $order->status }}</div>
        </div>
        <a href="{{ route('orders.invoice', $order) }}" class="btn btn-outline-primary btn-sm">View invoice</a>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header fw-semibold">Order Items</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Unit</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Line</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-semibold">Total</td>
                                <td class="text-end fw-semibold">{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            @if($order->delivery)
            <div class="card mt-3">
                <div class="card-header fw-semibold">Live Delivery Tracking</div>
                <div class="card-body">
                    <div id="map-placeholder" style="width: 100%; height: 350px; background-color: #e9ecef; border-radius: 4px; z-index: 1;" class="mb-3"></div>
                    <div id="distance-display" class="mb-3 fw-bold text-primary fs-5"></div>
                    
                    @if($order->delivery->last_lat && $order->delivery->last_lng)
                        <div class="mb-2"><span class="text-muted">Driver Position:</span> <span id="pos-text">{{ $order->delivery->last_lat }}, {{ $order->delivery->last_lng }}</span></div>
                        <div><span class="text-muted">Updated:</span> <span id="time-text">{{ $order->delivery->last_position_at ? $order->delivery->last_position_at->diffForHumans() : '-' }}</span></div>
                    @else
                        <div class="text-muted" id="initial-no-data">Waiting for driver location...</div>
                    @endif
                </div>
            </div>
            @endif
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header fw-semibold">Customer & RDC</div>
                <div class="card-body">
                    <div><span class="text-muted">Customer:</span> {{ $order->user->name }}</div>
                    <div><span class="text-muted">Email:</span> {{ $order->user->email }}</div>
                    <hr>
                    <div><span class="text-muted">RDC:</span> {{ $order->rdcCenter?->code ?? '-' }}</div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header fw-semibold">Delivery</div>
                <div class="card-body">
                    @if($order->delivery)
                        <div><span class="text-muted">Tracking:</span> {{ $order->delivery->tracking_code ?? '-' }}</div>
                        <div><span class="text-muted">Status:</span> {{ $order->delivery->status }}</div>
                        <div><span class="text-muted">Scheduled:</span> {{ optional($order->delivery->scheduled_at)->format('Y-m-d H:i') ?? '-' }}</div>
                        <div><span class="text-muted">Driver:</span> {{ $order->delivery->driver?->name ?? 'Unassigned' }}</div>

                        @if($order->delivery_lat && $order->delivery_lng)
                            <div class="mt-2"><span class="text-muted">Destination:</span> {{ $order->delivery_lat }}, {{ $order->delivery_lng }}</div>
                        @endif
                    @else
                        <div class="text-muted">No delivery record yet.</div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header fw-semibold">Payment / Invoice</div>
                <div class="card-body">
                    @if($order->payment)
                        <div><span class="text-muted">Status:</span> {{ $order->payment->status }}</div>
                        <div><span class="text-muted">Method:</span> {{ $order->payment->method }}</div>
                        <div><span class="text-muted">Amount:</span> {{ number_format($order->payment->amount, 2) }}</div>
                        <div class="text-muted small mt-2">Online payment integration placeholder.</div>
                    @else
                        <div class="text-muted">No payment record yet.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($order->delivery)
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const map = L.map('map-placeholder').setView([0, 0], 2);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap'
                }).addTo(map);

                const bounds = [];
                let driverMarker = null;
                let routeLine = null;

                const driverIcon = L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                });

                @if($order->delivery_lat && $order->delivery_lng)
                    const destLat = {{ $order->delivery_lat }};
                    const destLng = {{ $order->delivery_lng }};
                    L.marker([destLat, destLng], {
                        title: "Customer Destination"
                    }).addTo(map).bindPopup("<b>Your Destination</b>");
                    bounds.push([destLat, destLng]);
                @endif

                function updateDriverPosition(lat, lng, humanTime) {
                    if (driverMarker) {
                        driverMarker.setLatLng([lat, lng]);
                        driverMarker.getPopup().setContent("<b>Driver Location</b><br>Updated " + humanTime);
                    } else {
                        driverMarker = L.marker([lat, lng], {
                            icon: driverIcon,
                            title: "Driver"
                        }).addTo(map).bindPopup("<b>Driver Location</b><br>Updated " + humanTime);
                    }

                    @if($order->delivery_lat && $order->delivery_lng)
                        const dLat = parseFloat(lat);
                        const dLng = parseFloat(lng);
                        const destL = parseFloat(destLat);
                        const destG = parseFloat(destLng);

                        if (routeLine) {
                            routeLine.setLatLngs([[destL, destG], [dLat, dLng]]);
                        } else {
                            routeLine = L.polyline([[destL, destG], [dLat, dLng]], {
                                color: '#0d6efd', weight: 4, opacity: 0.7, dashArray: '10, 10'
                            }).addTo(map);
                        }

                        const distanceMeters = map.distance([destL, destG], [dLat, dLng]);
                        const distanceText = distanceMeters < 1000 
                            ? Math.round(distanceMeters) + ' meters away'
                            : (distanceMeters / 1000).toFixed(2) + ' km away';
                        
                        const distEl = document.getElementById('distance-display');
                        if (distEl) distEl.innerText = '📍 Driver is approx. ' + distanceText;
                    @endif
                    
                    const posText = document.getElementById('pos-text');
                    if (posText) posText.innerText = lat.toFixed(5) + ', ' + lng.toFixed(5);
                    
                    const timeText = document.getElementById('time-text');
                    if (timeText) timeText.innerText = humanTime;
                    
                    const noData = document.getElementById('initial-no-data');
                    if (noData) noData.style.display = 'none';
                }

                @if($order->delivery->last_lat && $order->delivery->last_lng)
                    updateDriverPosition(
                        {{ $order->delivery->last_lat }}, 
                        {{ $order->delivery->last_lng }}, 
                        "{{ $order->delivery->last_position_at ? $order->delivery->last_position_at->diffForHumans() : 'recently' }}"
                    );
                    bounds.push([{{ $order->delivery->last_lat }}, {{ $order->delivery->last_lng }}]);
                @endif

                if (bounds.length > 0) {
                    map.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
                }

                setInterval(() => {
                    fetch('/deliveries/{{ $order->delivery->id }}/tracking-data', { headers: { 'ngrok-skip-browser-warning': 'true' } })
                        .then(res => res.json())
                        .then(data => {
                            if (data.last_lat && data.last_lng) {
                                updateDriverPosition(data.last_lat, data.last_lng, data.last_position_at_human);
                            }
                        })
                        .catch(err => console.error("Error fetching tracking data"));
                }, 5000);
            });
        </script>
    @endpush
    @endif
@endsection

