@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Delivery {{ $delivery->tracking_code ?? ('#'.$delivery->id) }}</h1>
            <div class="text-muted">Order: <a href="{{ route('orders.show', $delivery->order) }}">{{ $delivery->order->order_number }}</a></div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header fw-semibold">Status</div>
                <div class="card-body">
                    <div class="mb-2"><span class="text-muted">Current:</span> <span class="badge bg-secondary">{{ $delivery->status }}</span></div>
                    <div class="mb-2"><span class="text-muted">Scheduled:</span> {{ optional($delivery->scheduled_at)->format('Y-m-d H:i') ?? '-' }}</div>
                    <div class="mb-2"><span class="text-muted">Delivered:</span> {{ optional($delivery->delivered_at)->format('Y-m-d H:i') ?? '-' }}</div>
                    <div><span class="text-muted">Route notes:</span> {{ $delivery->route_notes ?? '-' }}</div>
                    
                    @if($delivery->order->delivery_lat && $delivery->order->delivery_lng)
                        <hr>
                        <div><span class="text-muted">Customer Destination:</span> {{ $delivery->order->delivery_lat }}, {{ $delivery->order->delivery_lng }}</div>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header fw-semibold">Live Tracking</div>
                <div class="card-body">
                    <div id="map-placeholder" style="width: 100%; height: 350px; background-color: #e9ecef; border-radius: 4px; z-index: 1;" class="mb-3"></div>
                    <div id="distance-display" class="mb-3 fw-bold text-primary fs-5"></div>
                    @if($delivery->last_lat && $delivery->last_lng)
                        <div class="mb-2"><span class="text-muted">Last Known Position:</span> <span id="pos-text">{{ $delivery->last_lat }}, {{ $delivery->last_lng }}</span></div>
                        <div><span class="text-muted">Updated:</span> <span id="time-text">{{ $delivery->last_position_at ? $delivery->last_position_at->diffForHumans() : '-' }}</span></div>
                    @else
                        <div class="text-muted" id="initial-no-data">Waiting for driver location...</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header fw-semibold">Update (Logistics)</div>
                <div class="card-body">
                    @if(auth()->user()?->role?->slug === 'logistics_staff' || auth()->user()?->role?->slug === 'admin')
                        <form method="POST" action="{{ route('deliveries.update', $delivery) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    @foreach(['Scheduled','In Transit','Delivered','Failed'] as $st)
                                        <option value="{{ $st }}" @selected(old('status', $delivery->status) === $st)>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Route notes</label>
                                <input class="form-control" name="route_notes" value="{{ old('route_notes', $delivery->route_notes) }}">
                            </div>

                            <button class="btn btn-primary w-100">Save Update</button>
                        </form>

                        @if(auth()->user()?->role?->slug === 'logistics_staff')
                            <hr class="my-4">
                            <h6 class="mb-3">Live Location Update</h6>
                            <button type="button" class="btn btn-outline-info w-100 mb-2" onclick="updateDriverLocation()">
                                📍 Ping My Location
                            </button>
                            <div id="location-status" class="form-text small text-muted"></div>

                            <script>
                                function updateDriverLocation() {
                                    const statusEl = document.getElementById('location-status');
                                    
                                    if (!confirm("IslandLink needs to access your current location. Allow?")) {
                                        statusEl.className = 'form-text small text-muted';
                                        statusEl.innerText = 'Location update cancelled.';
                                        return;
                                    }

                                    statusEl.innerText = 'Getting location...';

                                    if (!navigator.geolocation) {
                                        statusEl.className = 'form-text small text-danger';
                                        statusEl.innerText = 'Geolocation not supported by your browser.';
                                        return;
                                    }

                                    navigator.geolocation.getCurrentPosition(
                                        (position) => {
                                            const lat = position.coords.latitude;
                                            const lng = position.coords.longitude;
                                            
                                            fetch('/driver/deliveries/{{ $delivery->id }}/location', {
                                                method: 'PUT',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                    'ngrok-skip-browser-warning': 'true'
                                                },
                                                body: JSON.stringify({ lat: lat, lng: lng })
                                            })
                                            .then(async response => {
                                                if (!response.ok) {
                                                    const text = await response.text();
                                                    throw new Error('Backend returned ' + response.status + ': ' + text.substring(0, 50));
                                                }
                                                return response.json();
                                            })
                                            .then(data => {
                                                if(data.success) {
                                                    statusEl.className = 'form-text small text-success';
                                                    statusEl.innerText = 'Location updated successfully.';
                                                    setTimeout(() => window.location.reload(), 1000);
                                                } else {
                                                    statusEl.className = 'form-text small text-danger';
                                                    statusEl.innerText = 'Failed to update location.';
                                                }
                                            })
                                            .catch(err => {
                                                console.error(err);
                                                statusEl.className = 'form-text small text-danger';
                                                statusEl.innerText = 'Error occurred updating location.';
                                            });
                                        },
                                        (error) => {
                                            console.error(error);
                                            statusEl.className = 'form-text small text-danger';
                                            statusEl.innerText = 'Unable to get location. Check permissions.';
                                        }
                                    );
                                }
                            </script>
                        @endif

                    @else
                        <div class="text-muted">You don’t have permission to update deliveries.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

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

                @if($delivery->order->delivery_lat && $delivery->order->delivery_lng)
                    const destLat = {{ $delivery->order->delivery_lat }};
                    const destLng = {{ $delivery->order->delivery_lng }};
                    L.marker([destLat, destLng], {
                        title: "Customer Destination"
                    }).addTo(map).bindPopup("<b>Customer Destination</b>");
                    bounds.push([destLat, destLng]);
                @endif

                function updateDriverPosition(lat, lng, humanTime) {
                    if (driverMarker) {
                        driverMarker.setLatLng([lat, lng]);
                        driverMarker.getPopup().setContent("<b>Driver Location</b><br>Updated " + humanTime);
                    } else {
                        driverMarker = L.marker([lat, lng], {
                            icon: driverIcon,
                            title: "Driver Location"
                        }).addTo(map).bindPopup("<b>Driver Location</b><br>Updated " + humanTime);
                    }

                    @if($delivery->order->delivery_lat && $delivery->order->delivery_lng)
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

                @if($delivery->last_lat && $delivery->last_lng)
                    updateDriverPosition(
                        {{ $delivery->last_lat }}, 
                        {{ $delivery->last_lng }}, 
                        "{{ $delivery->last_position_at ? $delivery->last_position_at->diffForHumans() : 'recently' }}"
                    );
                    bounds.push([{{ $delivery->last_lat }}, {{ $delivery->last_lng }}]);
                @endif

                if (bounds.length > 0) {
                    map.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
                }

                // Live Tracking Polling (every 5 seconds)
                setInterval(() => {
                    fetch('/deliveries/{{ $delivery->id }}/tracking-data', { headers: { 'ngrok-skip-browser-warning': 'true' } })
                        .then(res => res.json())
                        .then(data => {
                            if (data.last_lat && data.last_lng) {
                                updateDriverPosition(data.last_lat, data.last_lng, data.last_position_at_human);
                            }
                        })
                        .catch(err => console.error("Error fetching live tracking data"));
                }, 5000);
            });
        </script>
    @endpush
@endsection

