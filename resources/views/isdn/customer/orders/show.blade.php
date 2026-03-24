@extends('layouts.storefront')

@section('content')
<div class="row g-4 mt-2">
    <div class="col-lg-12">
        <div class="d-flex align-items-center justify-content-between border-bottom pb-4 mb-4 mt-2">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item small"><a href="{{ route('orders.index') }}" class="text-secondary text-decoration-none">My Orders</a></li>
                        <li class="breadcrumb-item small active" aria-current="page">{{ $order->order_number }}</li>
                    </ol>
                </nav>
                <h2 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-truck-ramp-box text-primary me-2"></i> Track Order #{{ $order->order_number }}
                </h2>
                <div class="mt-1">
                    <span class="badge rounded-pill border border-2 px-3 py-2 
                        @if($order->status == 'Delivered') border-success bg-success bg-opacity-10 text-success @else border-primary bg-primary bg-opacity-10 text-primary @endif">
                        {{ $order->status }}
                    </span>
                    <span class="ms-3 text-muted small"><i class="fa-regular fa-clock me-1"></i> Placed on {{ $order->created_at->format('M d, Y | H:i') }}</span>
                </div>
            </div>
            @if($order->status == 'Delivered')
                <button class="btn btn-outline-success rounded-pill px-4 fw-bold">
                    <i class="fa-solid fa-check-double me-2"></i> Delivered
                </button>
            @else
                <div class="text-end">
                    <div class="text-muted small mb-1 fw-semibold">Estimated Delivery</div>
                    <div class="fw-bold text-primary fs-5">{{ $order->created_at->addDays(2)->format('M d, Y') }}</div>
                </div>
            @endif
        </div>
    </div>

    <!-- Main Sidebar (Order Items & Summary) -->
    <div class="col-lg-4 order-lg-2">
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
            <div class="card-header bg-dark text-white p-4">
                <h6 class="fw-bold mb-0">Order Summary</h6>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($order->orderItems as $item)
                        <li class="list-group-item p-4">
                            <div class="d-flex">
                                <div class="bg-light rounded p-2 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    @if($item->product->image)
                                        <img src="{{ $item->product->image }}" class="img-fluid rounded" alt="">
                                    @else
                                        <i class="fa-solid fa-box text-muted opacity-50"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="fw-bold mb-0 small">{{ $item->product->name }}</h6>
                                        <span class="fw-bold text-dark small">Rs. {{ number_format($item->unit_price * $item->quantity, 2) }}</span>
                                    </div>
                                    <div class="text-muted small mt-1">Qty: {{ $item->quantity }} x Rs. {{ number_format($item->unit_price, 2) }}</div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="card-footer bg-light p-4 border-top">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Subtotal</span>
                    <span class="fw-bold text-dark small">Rs. {{ number_format($order->total_amount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted small">Delivery Fee</span>
                    <span class="text-success fw-bold small">FREE</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <span class="fw-bold text-dark fs-5">Total Amount</span>
                    <span class="fw-bolder text-primary fs-4">Rs. {{ number_format($order->total_amount, 2) }}</span>
                </div>

                @if($errors->has('stripe'))
                    <div class="alert alert-warning border-0 rounded-4 small p-3 mb-3">
                        <i class="fa-solid fa-circle-exclamation me-2"></i> {{ $errors->first('stripe') }}
                    </div>
                @endif

                @if($order->payment && $order->payment->status === 'Unpaid')
                    <form method="POST" action="{{ route('orders.pay.stripe', $order) }}">
                        @csrf
                        <button class="btn btn-success w-100 rounded-pill fw-bold py-2 shadow-sm">
                            <i class="fa-brands fa-stripe me-2 fs-5"></i> Pay Online with Card
                        </button>
                    </form>
                    <div class="text-center mt-2 small text-muted italic">OR settle manually with driver on delivery</div>
                @elseif($order->payment && $order->payment->status === 'Paid')
                    <div class="alert alert-success border-0 rounded-pill mb-0 py-2 text-center small fw-bold">
                        <i class="fa-solid fa-check-circle me-1"></i> Payment Settled Online (Card)
                    </div>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <h6 class="fw-bold mb-3">Need Assistance?</h6>
            <p class="text-muted small mb-4">Contact our support center quoting your order number #{{ $order->order_number }}.</p>
            <a href="#" class="btn btn-outline-primary w-100 rounded-pill fw-bold">Contact Support</a>
        </div>
    </div>

    <!-- Left Column: Map & Delivery Info -->
    <div class="col-lg-8 order-lg-1">
        <!-- Live Map Card -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Live Order Tracking</h5>
                <div id="distance-display" class="badge rounded-pill bg-primary px-3 py-2 fw-bold" style="font-size: 0.8rem;">Calculating distance...</div>
            </div>
            <div id="tracking-map" style="width: 100%; height: 500px; background-color: #f1f5f9; z-index: 1;"></div>
            <div class="card-body p-4 bg-light border-top">
                <div class="row align-items-center">
                    <div class="col-md-6 border-end pr-md-4">
                        <div class="d-flex align-items-center mb-0">
                            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-semibold">Delivery Destination</div>
                                <div class="fw-bold text-dark small mb-0">{{ $order->delivery_address ?? 'User Geolocation Point' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 ps-md-4 mt-3 mt-md-0">
                        <div class="d-flex align-items-center mb-0">
                            <div class="bg-dark bg-opacity-10 text-dark p-3 rounded-circle me-3">
                                <i class="fa-solid fa-user-ninja"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-semibold">Assigned Delivery Agent</div>
                                <div class="fw-bold text-dark small mb-0">{{ $order->delivery->driver->name ?? 'Searching for agent...' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tracking Log/Steps -->
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-4">Order Status Timeline</h5>
            <div class="position-relative ms-2 ps-4 border-start border-2 border-primary border-opacity-25 py-2">
                @php 
                    $statuses = ['Pending', 'Confirmed', 'Shipped', 'Delivered'];
                    $currentStatusIndex = array_search($order->status, $statuses);
                    if($currentStatusIndex === false) $currentStatusIndex = 0;
                @endphp

                @foreach($statuses as $index => $statusName)
                    <div class="mb-5 position-relative">
                        <div class="position-absolute" style="left: -33px; top: 0;">
                            @if($index <= $currentStatusIndex)
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 24px; height: 24px; border: 4px solid #fff;">
                                    <i class="fa-solid fa-check small" style="font-size: 8px;"></i>
                                </div>
                            @else
                                <div class="rounded-circle bg-light text-muted d-flex align-items-center justify-content-center border" style="width: 24px; height: 24px; border: 4px solid #fff;"></div>
                            @endif
                        </div>
                        <div class="ms-1">
                            <h6 class="fw-bold mb-1 {{ $index <= $currentStatusIndex ? 'text-dark' : 'text-muted opacity-50' }}">{{ $statusName }}</h6>
                            <p class="text-muted small mb-0">
                                @if($order->status == $statusName)
                                    Current stage of your order. Updated {{ $order->updated_at->diffForHumans() }}.
                                @elseif($index < $currentStatusIndex)
                                    Completed successfuly.
                                @else
                                    Expected once the order progresses.
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <style>
        .breadcrumb-item + .breadcrumb-item::before { content: "\f105"; font-family: "Font Awesome 6 Free"; font-weight: 900; font-size: 0.6rem; color: #94a3b8; padding: 0 10px; }
        #tracking-map { width: 100%; height: 500px; background-color: #f1f5f9; z-index: 10; border-bottom: 3px solid #4f46e5; border-radius: 0 0 20px 20px; }
        .marker-pulse { background: #4f46e5; width: 15px; height: 15px; border-radius: 50%; box-shadow: 0 0 0 rgba(79, 70, 229, 0.4); animation: pulse 2s infinite; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.7); } 70% { box-shadow: 0 0 0 15px rgba(79, 70, 229, 0); } 100% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0); } }
        .leaflet-routing-container { display: none !important; }
    </style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const map = L.map('tracking-map', { scrollWheelZoom: false }).setView([7.4048, 81.8322], 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        let driverMarker = null, customerMarker = null, rdcMarker = null, routingControl = null;

        const customerIcon = L.divIcon({
            html: '<div style="background-color:#4f46e5; width:34px; height:34px; border-radius:50%; border:3px solid white; box-shadow:0 0 10px rgba(0,0,0,0.2); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-store text-white" style="font-size:14px;"></i></div>',
            iconSize: [34, 34], className: ''
        });
        const rdcIcon = L.divIcon({
            html: '<div style="background-color:#1e293b; width:40px; height:40px; border-radius:10%; border:3px solid white; box-shadow:0 0 10px rgba(0,0,0,0.2); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-warehouse text-white" style="font-size:18px;"></i></div>',
            iconSize: [40, 40], className: ''
        });
        const driverIcon = L.divIcon({
            html: '<div style="display:flex; flex-direction:column; align-items:center;"><div style="background-color:#ef4444; width:40px; height:40px; border-radius:50%; border:4px solid white; box-shadow:0 0 15px rgba(239, 68, 68, 0.4); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-motorcycle text-white" style="font-size:18px;"></i></div><div class="marker-pulse" style="margin-top:-8px;"></div></div>',
            iconSize: [40, 50], className: ''
        });

        function fetchTracking() {
            fetch(`/deliveries/{{ $order->id }}/tracking-data`)
            .then(res => res.json())
            .then(data => {
                const cPos = L.latLng(parseFloat(data.customer.lat), parseFloat(data.customer.lng));
                const dPos = L.latLng(parseFloat(data.driver.lat), parseFloat(data.driver.lng));
                const rPos = L.latLng(parseFloat(data.rdc.lat), parseFloat(data.rdc.lng));

                if (!customerMarker) {
                    customerMarker = L.marker(cPos, {icon: customerIcon}).addTo(map).bindPopup("<b>" + data.customer.label + "</b>");
                }
                if (!rdcMarker) {
                    rdcMarker = L.marker(rPos, {icon: rdcIcon}).addTo(map).bindPopup("<b>Origin Warehouse: " + data.rdc.name + "</b>");
                }

                // Initial Routing (RDC to Customer) - "The Plan"
                if (!routingControl) {
                    routingControl = L.Routing.control({
                        waypoints: [rPos, cPos],
                        routeWhileDragging: false,
                        addWaypoints: false,
                        draggableWaypoints: false,
                        fitSelectedRoutes: true,
                        show: false,
                        lineOptions: {
                            styles: [{color: '#6366f1', opacity: 0.6, weight: 6}]
                        }
                    }).addTo(map);
                }

                if (data.is_in_transit) {
                    // Update Courier Position
                    if (!driverMarker) {
                        driverMarker = L.marker(dPos, {icon: driverIcon}).addTo(map).bindPopup("<b>Courier in Transit</b>").openPopup();
                    } else {
                        driverMarker.setLatLng(dPos);
                    }
                    
                    // Update routing to be from Driver to Customer if in transit? 
                    // No, usually best to show the whole planned route and the driver on top of it.
                }

                // Update distance calculation based on Driver to Customer
                const rad = Math.PI / 180;
                const dist = 6371 * Math.acos(Math.sin(dPos.lat*rad) * Math.sin(cPos.lat*rad) + Math.cos(dPos.lat*rad) * Math.cos(cPos.lat*rad) * Math.cos((cPos.lng-dPos.lng)*rad));
                
                const distDisp = document.getElementById('distance-display');
                if (distDisp) {
                    if (data.is_in_transit) {
                        distDisp.innerHTML = `<i class="fa-solid fa-truck-fast me-1"></i> ${dist.toFixed(1)} km to your store`;
                        distDisp.className = "badge rounded-pill bg-success px-3 py-2 fw-bold shadow-sm";
                    } else {
                        distDisp.innerHTML = `<i class="fa-solid fa-info-circle me-1"></i> Order is ${data.order_status}. Route mapped.`;
                        distDisp.className = "badge rounded-pill bg-primary px-3 py-2 fw-bold shadow-sm";
                    }
                }
            });
        }

        fetchTracking();
        setInterval(fetchTracking, 7000);
    });
</script>
@endpush
