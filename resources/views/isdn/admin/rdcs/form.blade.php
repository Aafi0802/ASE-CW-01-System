@extends('layouts.isdn')

@section('content')
<div class="row g-4 mt-2 justify-content-center">
    <div class="col-lg-8">
        <div class="p-4 rounded-4 bg-white shadow-sm border-start border-4 border-info mb-4 d-flex justify-content-between align-items-center">
            <div>
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1"><li class="breadcrumb-item small"><a href="{{ route('admin.rdcs.index') }}" class="text-secondary text-decoration-none">Infrastructure</a></li><li class="breadcrumb-item small active">{{ isset($center) ? 'Edit Record' : 'Add New Center' }}</li></ol></nav>
                <h3 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-industry text-info me-2"></i> {{ isset($center) ? 'Hub: '.$center->name : 'Register Regional Center' }}</h3>
            </div>
            <a href="{{ route('admin.rdcs.index') }}" class="btn btn-outline-info rounded-pill px-4 fw-bold"><i class="fa-solid fa-arrow-left me-2"></i> Board Overview</a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white p-4 border-0 border-bottom d-flex justify-content-between align-items-center"><h5 class="fw-bold mb-0 text-dark">Regional Node Configuration</h5></div>
            <div class="card-body p-4">
                <form action="{{ isset($center) ? route('admin.rdcs.update', $center) : route('admin.rdcs.store') }}" method="POST">
                    @csrf
                    @if(isset($center)) @method('PUT') @endif

                    <div class="row g-4">
                        <div class="col-md-6"><label class="small fw-bold text-muted mb-2 text-uppercase">Internal Hub Code</label><input type="text" name="code" value="{{ old('code', $center->code ?? '') }}" class="form-control border-2 shadow-sm rounded-pill px-3 py-2" required placeholder="e.g. HUB-SOUTH"></div>
                        <div class="col-md-6"><label class="small fw-bold text-muted mb-2 text-uppercase">Hub Display Name</label><input type="text" name="name" value="{{ old('name', $center->name ?? '') }}" class="form-control border-2 shadow-sm rounded-pill px-3 py-2" required placeholder="Galle Regional Hub"></div>
                        <div class="col-md-12"><label class="small fw-bold text-muted mb-2 text-uppercase">Province / Region</label><select name="region" class="form-select border-2 shadow-sm rounded-pill px-3 py-2" required><option value="">-- Provincial Geo-Region --</option><option value="North" @selected(old('region', $center->region ?? '') == 'North')>North Province</option><option value="South" @selected(old('region', $center->region ?? '') == 'South')>South Province</option><option value="East" @selected(old('region', $center->region ?? '') == 'East')>East Province</option><option value="West" @selected(old('region', $center->region ?? '') == 'West')>West Province</option><option value="Central" @selected(old('region', $center->region ?? '') == 'Central')>Central Province</option></select></div>
                        <div class="col-md-7"><label class="small fw-bold text-muted mb-2 text-uppercase">Endpoint / Address</label><textarea name="address" class="form-control border-2 shadow-sm rounded-3 px-3 py-2" rows="3" required placeholder="Physical street location and coordinates...">{{ old('address', $center->address ?? '') }}</textarea></div>
                        <div class="col-md-5"><label class="small fw-bold text-muted mb-2 text-uppercase">Contact Hotline</label><input type="text" name="phone" value="{{ old('phone', $center->phone ?? '') }}" class="form-control border-2 shadow-sm rounded-pill px-3 py-2" placeholder="+94 XX XXX XX XX"></div>
                        <div class="col-12 mt-4 text-center"><button type="submit" class="btn btn-info rounded-pill px-5 fw-bold shadow-sm py-3 text-white border-2"><i class="fa-solid fa-shield-halved me-2"></i> {{ isset($center) ? 'Save Regional Hub Node' : 'Register Provincial Node Hub' }}</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
