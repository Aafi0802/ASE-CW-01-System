@extends('layouts.storefront')

@section('content')
    <div class="row g-5">
        <div class="col-lg-7">
            <h2 class="h3 fw-bold text-dark mb-4 border-bottom pb-3"><i class="fa-solid fa-truck text-primary me-2"></i> Checkout & Delivery</h2>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('orders.store') }}" id="order-form">
                        @csrf
                        
                        <!-- Map Cart Items to Backend API format -->
                        @foreach($cart as $id => $item)
                            <input type="hidden" name="items[{{ $id }}]" value="{{ $item['quantity'] }}">
                        @endforeach

                        <div class="mb-4 text-start">
                            <label class="form-label fw-bold text-dark"><i class="fa-solid fa-warehouse text-secondary me-2"></i> Select Fulfillments Center</label>
                            <select name="rdc_center_id" class="form-select form-select-lg border border-2 required shadow-sm" style="border-radius: 10px;" required>
                                <option value="">-- Choose closest Distribution Center --</option>
                                @foreach($rdcCenters as $rdc)
                                    <option value="{{ $rdc->id }}" @selected(old('rdc_center_id') == $rdc->id)>
                                        {{ $rdc->code }} - {{ $rdc->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-5 text-start">
                            <label class="form-label fw-bold text-dark"><i class="fa-solid fa-location-dot text-danger me-2"></i> Drop-off Location</label>
                            
                            <div class="card p-3 mb-2 border border-2 shadow-sm" style="border-radius: 12px;">
                                <div class="d-flex align-items-center mb-3">
                                    <button type="button" class="btn btn-dark rounded-pill fw-semibold shadow-sm px-4 me-3" onclick="getCurrentLocation()">
                                        <i class="fa-solid fa-location-crosshairs text-info me-2"></i> Auto-Locate Me
                                    </button>
                                    <span id="location-text" class="text-muted fw-semibold px-2 py-1 rounded bg-light border border-light">No location selected</span>
                                </div>
                                <input type="hidden" name="delivery_lat" id="delivery_lat" value="{{ old('delivery_lat') }}">
                                <input type="hidden" name="delivery_lng" id="delivery_lng" value="{{ old('delivery_lng') }}">
                                <div id="checkout-map-placeholder" class="rounded overflow-hidden shadow-sm" style="width: 100%; height: 350px; background-color: #f1f5f9; z-index: 1;"></div>
                                @error('delivery_lat')
                                    <div class="text-danger small mt-2 fw-semibold"><i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button class="btn btn-theme w-100 py-3 fs-5 shadow-lg fw-bold" style="border-radius: 12px;">
                            <i class="fa-solid fa-check-circle me-2 text-white-50"></i> Place Order Now
                        </button>
                    </form>
                </div>
            </div>
            
            <a href="{{ route('storefront.cart') }}" class="btn btn-link text-muted text-decoration-none fw-semibold">
                <i class="fa-solid fa-arrow-left me-2"></i> Return to Cart
            </a>
        </div>
        
        <div class="col-lg-5">
            <div class="card border-0 shadow-lg sticky-top" style="top: 100px; border-radius: 15px; overflow: hidden;">
                <div class="bg-dark text-white p-4">
                    <h5 class="fw-bold mb-0">Order Summary</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($cart as $item)
                            <li class="list-group-item p-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-secondary rounded-pill me-3 px-3 py-2 fs-6 shadow-sm">{{ $item['quantity'] }}</span>
                                        <div>
                                            <h6 class="fw-bold mb-1 text-dark">{{ $item['name'] }}</h6>
                                            <div class="text-muted small">Rs. {{ number_format($item['price'], 2) }} each</div>
                                        </div>
                                    </div>
                                    <div class="fw-bold fs-5 text-dark">
                                        ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="card-footer bg-light p-4 border-top">
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Items Subtotal</span>
                        <span class="fw-semibold">Rs. {{ number_format($total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Taxes & Fees</span>
                        <span class="text-success fw-bold">Included</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 text-muted">
                        <span>Delivery Fee</span>
                        <span class="text-success fw-bold">Free</span>
                    </div>
                    <hr class="mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-4 text-dark fw-bold">Total Due</span>
                        <span class="fs-2 text-primary fw-bolder">Rs. {{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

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

    map.on('click', function(e) {
        updateLocationDisplay(e.latlng.lat, e.latlng.lng);
    });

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
        info.className = "text-success small fw-bold px-2 py-1 bg-success bg-opacity-10 border border-success rounded ms-2";
        info.innerHTML = `<i class="fa-solid fa-check me-1"></i> Target Locked: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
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
                info.className = "text-danger small fw-semibold";
                info.innerHTML = "<i class='fa-solid fa-triangle-exclamation'></i> Access denied. Please click the map or search.";
            }
        );
    }

    document.addEventListener('DOMContentLoaded', () => {
        getCurrentLocation();
    });

    document.getElementById('order-form').addEventListener('submit', function(e) {
        if (!document.getElementById('delivery_lat').value || !document.getElementById('delivery_lng').value) {
            e.preventDefault();
            alert('Please select your delivery location on the map before continuing!');
            document.getElementById('checkout-map-placeholder').scrollIntoView({ behavior: 'smooth' });
        }
    });

    // Automatically clear the session cart right after submitting so it doesn't linger
    document.getElementById('order-form').addEventListener('submit', function() {
        if (document.getElementById('delivery_lat').value) {
            fetch('{{ route('storefront.cart.clear') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }});
        }
    });
</script>
@endpush
