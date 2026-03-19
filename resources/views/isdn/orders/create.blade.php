@extends('layouts.isdn')

@section('content')
    <h1 class="h4 mb-3">Place Order</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('orders.store') }}" id="order-form">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Select RDC (fulfilment)</label>
                    <select name="rdc_center_id" class="form-select" required>
                        <option value="">-- Select --</option>
                        @foreach($rdcCenters as $rdc)
                            <option value="{{ $rdc->id }}" @selected(old('rdc_center_id') == $rdc->id)>
                                {{ $rdc->code }} - {{ $rdc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Delivery Location</label>
                    <div class="card p-3 mb-2 bg-light border-0">
                        <div class="d-flex align-items-center mb-2">
                            <button type="button" class="btn btn-sm btn-outline-info me-2" onclick="getCurrentLocation()">📍 Use Current Location</button>
                            <span id="location-text" class="text-muted small">No location selected</span>
                        </div>
                        <input type="hidden" name="delivery_lat" id="delivery_lat" value="{{ old('delivery_lat') }}">
                        <input type="hidden" name="delivery_lng" id="delivery_lng" value="{{ old('delivery_lng') }}">
                        <div id="checkout-map-placeholder" style="width: 100%; height: 300px; background-color: #e9ecef; border-radius: 4px; z-index: 1;"></div>
                        @error('delivery_lat')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @push('styles')
                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
                    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
                @endpush

                @push('scripts')
                <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
                <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
                <script>
                    const map = L.map('checkout-map-placeholder').setView([0, 0], 2);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '© OpenStreetMap'
                    }).addTo(map);

                    let marker = null;

                    // 1. Manually choose by clicking map
                    map.on('click', function(e) {
                        updateLocationDisplay(e.latlng.lat, e.latlng.lng);
                    });

                    // 2. Search Address Bar (Geocoder)
                    L.Control.geocoder({
                        defaultMarkGeocode: false
                    })
                    .on('markgeocode', function(e) {
                        const lat = e.geocode.center.lat;
                        const lng = e.geocode.center.lng;
                        map.fitBounds(e.geocode.bbox);
                        updateLocationDisplay(lat, lng);
                    })
                    .addTo(map);

                    function updateLocationDisplay(lat, lng) {
                        if (marker) map.removeLayer(marker);
                        marker = L.marker([lat, lng]).addTo(map);
                        
                        document.getElementById('delivery_lat').value = lat;
                        document.getElementById('delivery_lng').value = lng;
                        
                        const info = document.getElementById('location-text');
                        info.className = "text-success small fw-semibold";
                        info.innerText = `Location selected: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                    }

                    function getCurrentLocation() {
                        const info = document.getElementById('location-text');
                        info.innerText = "Requesting location...";
                        if (!navigator.geolocation) {
                            info.innerText = "Geolocation not supported.";
                            return;
                        }
                        navigator.geolocation.getCurrentPosition(
                            pos => {
                                updateLocationDisplay(pos.coords.latitude, pos.coords.longitude);
                                map.setView([pos.coords.latitude, pos.coords.longitude], 15);
                            },
                            err => {
                                info.className = "text-danger small";
                                info.innerText = "Location access denied. Please click the map or search your address.";
                            }
                        );
                    }

                    // Auto-load location immediately
                    document.addEventListener('DOMContentLoaded', () => {
                        getCurrentLocation();
                    });

                    document.getElementById('order-form').addEventListener('submit', function(e) {
                        if (!document.getElementById('delivery_lat').value || !document.getElementById('delivery_lng').value) {
                            e.preventDefault();
                            alert('Please select a delivery location on the map before submitting your order!');
                            document.getElementById('checkout-map-placeholder').scrollIntoView({ behavior: 'smooth' });
                        }
                    });
                </script>
                @endpush

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Product</th>
                            <th class="text-end">UNIT PRICE</th>
                            <th style="width: 140px">Qty</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <div class="text-muted small">{{ $product->category->name }} • SKU {{ $product->sku }}</div>
                                </td>
                                <td class="text-end">Rs. {{ number_format($product->effective_price, 2) }}</td>
                                <td>
                                    <input
                                        type="number"
                                        min="0"
                                        class="form-control form-control-sm"
                                        name="items[{{ $product->id }}]"
                                        value="{{ old('items.'.$product->id, 0) }}"
                                    >
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Submit order</button>
                    <a class="btn btn-outline-secondary" href="{{ route('orders.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

