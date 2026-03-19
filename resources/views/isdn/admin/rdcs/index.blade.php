@extends('layouts.isdn')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 mt-2">
    <div>
        <h2 class="fw-bold mb-1 text-dark">Distribution Centres</h2>
        <p class="text-muted small mb-0">Management of provincial Regional Distribution Centres (RDCs)</p>
    </div>
    <a href="{{ route('admin.rdcs.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
        <i class="fa-solid fa-plus me-2"></i> Register New RDC
    </a>
</div>

<div class="row g-4">
    @foreach($centers as $center)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-dark p-4 border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small fw-bold text-uppercase mb-1">PROVINCIAL HUB</div>
                        <h4 class="text-white fw-bold mb-0">{{ $center->name }}</h4>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-4 text-center">
                        <div class="col-6"><div class="bg-light p-3 rounded-4"><div class="text-muted small fw-bold mb-1">Stock SKU</div><div class="h4 fw-bold mb-0 text-dark">{{ $center->inventories_count }}</div></div></div>
                        <div class="col-6"><div class="bg-light p-3 rounded-4"><div class="text-muted small fw-bold mb-1">Sales</div><div class="h4 fw-bold mb-0 text-dark">{{ $center->orders_count }}</div></div></div>
                    </div>
                    <div class="mb-3 small">
                        <div class="fw-bold text-muted text-uppercase mb-1">Province</div>
                        <div class="fw-bold text-dark"><i class="fa-solid fa-map-location-dot me-2 text-primary"></i> {{ $center->region }}</div>
                    </div>
                    <div class="mb-4 small">
                        <div class="fw-bold text-muted text-uppercase mb-1">Endpoint / Address</div>
                        <div class="text-muted small font-italic">{{ $center->address }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                         <div class="text-muted small fw-bold"><i class="fa-solid fa-users me-2"></i> {{ $center->staff_count }} Staff</div>
                         <div class="btn-group rounded-pill border overflow-hidden shadow-sm">
                            <a href="{{ route('admin.rdcs.edit', $center) }}" class="btn btn-sm btn-white border-0 px-3 py-2"><i class="fa-solid fa-gear text-primary"></i></a>
                            <form action="{{ route('admin.rdcs.destroy', $center) }}" method="POST" class="d-inline" onsubmit="return confirm('Security Check: Decommissioning this center will block regional operations. Proceed?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-white border-0 px-3 py-2 border-start"><i class="fa-solid fa-trash text-danger"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
