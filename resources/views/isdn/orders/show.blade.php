@extends('layouts.isdn')

@section('content')
<div class="row g-4 mt-2 mb-5">
    <div class="col-lg-12">
        <div class="p-4 rounded-4 bg-white shadow-sm border-start border-4 border-primary mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Order Transaction Detail</div>
                    <h2 class="fw-bold mb-0 text-dark">REF: {{ $order->order_number }}</h2>
                    <div class="mt-2 text-muted small"><i class="fa-solid fa-clock me-1"></i> Recorded on {{ $order->created_at->format('M d, Y | H:i') }}</div>
                </div>
                <div class="col-auto">
                    <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary border-0 fw-bold px-4"><i class="fa-solid fa-arrow-left me-2"></i> Back to List</a>
                        <button class="btn btn-primary fw-bold px-4"><i class="fa-solid fa-print me-2"></i> Print Invoice</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Control Bar -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 p-4 overflow-hidden mb-4 border-top border-4 border-info">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <div class="fw-bold text-dark small mb-1">CURRENT STATUS</div>
                    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary px-3 py-2 fw-semibold">{{ $order->status }}</span>
                </div>
                <div class="col-md-9 text-md-end mt-3 mt-md-0">
                    <form action="{{ route('orders.update', $order) }}" method="POST" class="d-flex align-items-center justify-content-md-end gap-2">
                        @csrf @method('PUT')
                        <span class="fw-bold text-muted small me-2">Transition Order Status:</span>
                        <div class="input-group" style="width: 260px;">
                            <select name="status" class="form-select border-2 rounded-start-pill shadow-none" required>
                                <option value="Pending" @selected($order->status == 'Pending')>Pending Payment</option>
                                <option value="Confirmed" @selected($order->status == 'Confirmed')>Order Confirmed</option>
                                <option value="Shipped" @selected($order->status == 'Shipped')>Shipped (In Transit)</option>
                                <option value="Delivered" @selected($order->status == 'Delivered')>Delivered to User</option>
                                <option value="Cancelled" @selected($order->status == 'Cancelled')>Cancelled Order</option>
                            </select>
                            <button class="btn btn-info rounded-end-pill px-4 fw-bold text-white shadow-sm border-2">Update Stage</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="col-lg-8">
        <!-- Order Items Card -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white p-4 border-0 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Purchased Products</h5>
                <span class="badge bg-light text-dark fw-bold">{{ $order->orderItems->count() }} Total Items</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="ps-4">PRODUCT / SKU</th>
                                <th>UNIT PRICE</th>
                                <th class="text-center">QTY</th>
                                <th class="text-end pe-4">SUBTOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded p-2 me-3" style="width: 40px; height: 40px;">
                                                <i class="fa-solid fa-box text-muted"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark mb-0">{{ $item->product->name }}</div>
                                                <div class="text-muted small">ID: {{ $item->product->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="small fw-semibold text-muted">Rs. {{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-center"><span class="badge bg-secondary opacity-75">{{ $item->quantity }}</span></td>
                                    <td class="text-end pe-4 fw-bold text-dark">Rs. {{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light border-top">
                            <tr>
                                <td colspan="3" class="text-end fw-bold text-muted small py-3">Order Total Gross Revenue:</td>
                                <td class="text-end pe-4 fw-bold text-primary fs-5">Rs. {{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tracking Map Widget -->
        @if($order->status != 'Pending' && $order->delivery)
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Fleet Logistics / Real-time Route</h5>
                    <div id="distance-display" class="badge rounded-pill bg-success px-3 py-2 fw-bold" style="font-size: 0.8rem;">Awaiting position update...</div>
                </div>
                <div id="tracking-map" style="width: 100%; height: 450px; background-color: #f1f5f9; z-index: 1;"></div>
            </div>
        @endif
    </div>

    <!-- Right Sidebar -->
    <div class="col-lg-4">
        <!-- Customer Info -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden p-4">
            <h6 class="fw-bold text-muted small mb-3 text-uppercase"><i class="fa-solid fa-address-card me-2"></i> Client Information</h6>
            <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-3">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                    <i class="fa-solid fa-user-tie fs-4"></i>
                </div>
                <div>
                    <div class="fw-bold text-dark mb-0 fs-6">{{ $order->user->name }}</div>
                    <div class="text-muted small mb-0">{{ $order->user->email }}</div>
                </div>
            </div>
            <div class="small fw-bold text-muted mb-1">Shipping Destination Map point:</div>
            <div class="alert alert-info border-0 py-2 small mb-0 fw-bold">
                <i class="fa-solid fa-location-dot me-2"></i> {{ $order->delivery_lat }}, {{ $order->delivery_lng }}
            </div>
        </div>

        <!-- Fulfillment Center -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden p-4 bg-dark text-white">
            <h6 class="fw-bold text-white-50 small mb-4 text-uppercase"><i class="fa-solid fa-industry me-2"></i> Fulfillment Center</h6>
            <div class="d-flex align-items-center">
                <div class="bg-white bg-opacity-10 text-white p-3 rounded-circle me-3 border border-white border-opacity-25">
                    <i class="fa-solid fa-warehouse fs-4"></i>
                </div>
                <div>
                    <div class="fw-bold text-white mb-0 h5">{{ $order->rdcCenter?->name }}</div>
                    <div class="text-white-50 small mb-0">RDC CODE: {{ $order->rdcCenter?->code }}</div>
                </div>
            </div>
        </div>

        <!-- Payment Details -->
        @if($order->payment)
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden p-4">
                <h6 class="fw-bold text-muted small mb-3 text-uppercase"><i class="fa-solid fa-money-bill-transfer me-2"></i> Payment Status</h6>
                <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 mb-3">
                    <div>
                        <div class="fw-bold text-dark small">REF: {{ $order->payment->reference }}</div>
                        <div class="text-muted small">Channel: {{ $order->payment->method }}</div>
                    </div>
                    <span class="badge border border-2 px-3 py-2 rounded-pill border-success bg-success bg-opacity-10 text-success small">
                        {{ $order->payment->status }}
                    </span>
                </div>
                <div class="fw-bold text-center text-muted small">Payment amount: Rs. {{ number_format($order->payment->amount, 2) }}</div>
            </div>
        @else
            @if(in_array(auth()->user()?->primaryRole?->slug, ['admin', 'logistics_staff', 'rdc_staff']))
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden p-4 border-start border-4 border-warning bg-warning bg-opacity-10">
                    <h6 class="fw-bold text-dark small mb-3 text-uppercase"><i class="fa-solid fa-hand-holding-dollar me-2" style="color: #ca8a04;"></i> Record Doorstep Collection</h6>
                    <form action="{{ route('deliveries.confirm_collection', $order->delivery) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="small fw-bold text-muted mb-1 text-uppercase">Payment Medium</label>
                            <select name="collection_method" class="form-select border-2 shadow-sm rounded-pill" required onchange="this.value=='Cheque' ? document.getElementById('cheque_box').classList.remove('d-none') : document.getElementById('cheque_box').classList.add('d-none')">
                                <option value="Cash">Cash (Immediate Settlement)</option>
                                <option value="Cheque">Bank Cheque</option>
                            </select>
                        </div>
                        <div id="cheque_box" class="mb-3 d-none">
                            <label class="small fw-bold text-muted mb-1 text-uppercase">Serial #</label>
                            <input type="text" name="cheque_number" class="form-control border-2 shadow-sm rounded-pill" placeholder="Cheque Reference">
                        </div>
                        <div class="mb-3">
                            <textarea name="collection_notes" class="form-control border-2 shadow-sm rounded-3" rows="1" placeholder="Add note..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold text-dark">
                            <i class="fa-solid fa-check-double me-2"></i> Confirm Field Payment
                        </button>
                    </form>
                </div>
            @endif
        @endif
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <style>
        #tracking-map { width: 100%; height: 450px; background-color: #f1f5f9; z-index: 10; border-radius: 12px; border: 1px solid #e2e8f0; }
        .marker-pulse { background: #4f46e5; width: 12px; height: 12px; border-radius: 50%; box-shadow: 0 0 0 rgba(79, 70, 229, 0.4); animation: pulse 2s infinite; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.7); } 70% { box-shadow: 0 0 0 15px rgba(79, 70, 229, 0); } 100% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0); } }
        .leaflet-routing-container { display: none !important; }
    </style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
@if($order->status != 'Pending' && $order->delivery)
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const map = L.map('tracking-map', { scrollWheelZoom: false }).setView([7.4, 81.8], 9);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        let driverMarker = null, customerMarker = null, rdcMarker = null, routingControl = null;

        const customerIcon = L.divIcon({
            html: '<div style="background-color:#4f46e5; width:30px; height:30px; border-radius:50%; border:3px solid white; box-shadow:0 0 10px rgba(0,0,0,0.2); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-store text-white" style="font-size:12px;"></i></div>',
            iconSize: [30, 30], className: ''
        });
        const rdcIcon = L.divIcon({
            html: '<div style="background-color:#1e293b; width:36px; height:36px; border-radius:8px; border:3px solid white; box-shadow:0 0 10px rgba(0,0,0,0.2); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-warehouse text-white" style="font-size:14px;"></i></div>',
            iconSize: [36, 36], className: ''
        });
        const driverIcon = L.divIcon({
            html: '<div style="display:flex; flex-direction:column; align-items:center;"><div style="background-color:#ef4444; width:36px; height:36px; border-radius:50%; border:4px solid white; box-shadow:0 0 15px rgba(239, 68, 68, 0.4); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-motorcycle text-white" style="font-size:16px;"></i></div><div class="marker-pulse" style="margin-top:-8px;"></div></div>',
            iconSize: [36, 46], className: ''
        });

        function fetchTracking() {
            fetch(`/deliveries/{{ $order->id }}/tracking-data`, {
                headers: { 'ngrok-skip-browser-warning': 'true' }
            })
            .then(res => res.json())
            .then(data => {
                const cPos = L.latLng(parseFloat(data.customer.lat), parseFloat(data.customer.lng));
                const dPos = L.latLng(parseFloat(data.driver.lat), parseFloat(data.driver.lng));
                const rPos = L.latLng(parseFloat(data.rdc.lat), parseFloat(data.rdc.lng));

                if (!customerMarker) customerMarker = L.marker(cPos, {icon: customerIcon}).addTo(map).bindPopup("<b>Client Destination</b>");
                if (!rdcMarker) rdcMarker = L.marker(rPos, {icon: rdcIcon}).addTo(map).bindPopup("<b>Origin Warehouse</b>");

                if (!routingControl) {
                    routingControl = L.Routing.control({
                        waypoints: [rPos, cPos],
                        routeWhileDragging: false,
                        addWaypoints: false,
                        draggableWaypoints: false,
                        fitSelectedRoutes: true,
                        show: false,
                        lineOptions: { styles: [{color: '#6366f1', opacity: 0.6, weight: 6}] }
                    }).addTo(map);
                }

                if (data.is_in_transit) {
                    if (!driverMarker) driverMarker = L.marker(dPos, {icon: driverIcon}).addTo(map).bindPopup("<b>Live Courier Position</b>").openPopup();
                    else driverMarker.setLatLng(dPos);
                }

                const distDisp = document.getElementById('distance-display');
                if (distDisp) {
                    const rad = Math.PI / 180;
                    const distKm = 6371 * Math.acos(Math.sin(dPos.lat*rad) * Math.sin(cPos.lat*rad) + Math.cos(dPos.lat*rad) * Math.cos(cPos.lat*rad) * Math.cos((cPos.lng-dPos.lng)*rad));
                    distDisp.innerHTML = data.is_in_transit ? `<i class="fa-solid fa-route me-1"></i> Fleet Status: ${distKm.toFixed(1)} km to target` : `<i class="fa-solid fa-info me-1"></i> Planned Hub Origin: ${data.rdc.name}`;
                }
            });
        }

        fetchTracking();
        setInterval(fetchTracking, 7000);
    });
</script>
@endif
@endpush

