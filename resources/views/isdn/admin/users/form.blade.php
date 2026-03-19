@extends('layouts.isdn')

@section('content')
<div class="row g-4 mt-2 justify-content-center">
    <div class="col-lg-8">
        <div class="p-4 rounded-4 bg-white shadow-sm border-start border-4 border-info mb-4 d-flex justify-content-between align-items-center">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item small"><a href="{{ route('admin.users.index') }}" class="text-secondary text-decoration-none">Identity Management</a></li>
                        <li class="breadcrumb-item small active" aria-current="page">{{ isset($user) ? 'Edit Record' : 'Create Account' }}</li>
                    </ol>
                </nav>
                <h3 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-address-book text-info me-2"></i> {{ isset($user) ? 'Security Account: '.$user->name : 'Provision Digital Identity' }}
                </h3>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-info rounded-pill px-4 fw-bold">
                <i class="fa-solid fa-arrow-left me-2"></i> User Overview
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white p-4 border-0 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">Digital Access Configuration</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted mb-2 text-uppercase">Full Display Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control border-2 shadow-sm rounded-pill px-3 py-2" required placeholder="Full Name">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted mb-2 text-uppercase">Direct Email Endpoint</label>
                            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control border-2 shadow-sm rounded-pill px-3 py-2" required placeholder="email@isdn.lk">
                        </div>

                        <div class="col-md-6">
                            <label class="small fw-bold text-muted mb-2 text-uppercase">Security Role Assignment</label>
                            <select name="role_id" class="form-select border-2 shadow-sm rounded-pill px-3 py-2" required>
                                <option value="">-- Choose Access Level --</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id ?? '') == $role->id)>{{ $role->name }} ({{ $role->slug }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted mb-2 text-uppercase">Regional Distribution Center (RDC)</label>
                            <select name="rdc_center_id" class="form-select border-2 shadow-sm rounded-pill px-3 py-2">
                                <option value="">-- No Center Affiliation (External/HO) --</option>
                                @foreach($rdcCenters as $center)
                                    <option value="{{ $center->id }}" @selected(old('rdc_center_id', $user->rdc_center_id ?? '') == $center->id)>{{ $center->code }} - {{ $center->name }}</option>
                                @endforeach
                            </select>
                            <div class="text-muted small mt-1">Leave empty for Head Office as staff or Retail Customers.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="small fw-bold text-muted mb-2 text-uppercase">Passphrase (New)</label>
                            <input type="password" name="password" class="form-control border-2 shadow-sm rounded-pill px-3 py-2" {{ isset($user) ? '' : 'required' }} placeholder="••••••••">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted mb-2 text-uppercase">Confirm Security Passphrase</label>
                            <input type="password" name="password_confirmation" class="form-control border-2 shadow-sm rounded-pill px-3 py-2" {{ isset($user) ? '' : 'required' }} placeholder="••••••••">
                        </div>

                        <div class="col-12 mt-4 text-center">
                            <button type="submit" class="btn btn-info rounded-pill px-5 fw-bold shadow-sm py-3 text-white border-2">
                                <i class="fa-solid fa-shield-halved me-2"></i> {{ isset($user) ? 'Save Identity Changes' : 'Provision Digital Identity' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
