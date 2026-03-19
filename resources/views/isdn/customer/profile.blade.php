@extends('layouts.storefront')

@section('content')
<div class="row g-4 mt-2">
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="bg-dark p-4 text-center">
                <div class="rounded-circle bg-white bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fa-regular fa-user text-white fs-1"></i>
                </div>
                <h6 class="text-white fw-bold mb-1">{{ $user->name }}</h6>
                <p class="text-white-50 small mb-0">{{ $user->email }}</p>
            </div>
            <div class="list-group list-group-flush small fw-bold">
                <a href="#profile" class="list-group-item list-group-item-action py-3 border-0 active bg-primary bg-opacity-10 text-primary">
                    <i class="fa-solid fa-user-gear me-2"></i> Profile Info
                </a>
                <a href="#security" class="list-group-item list-group-item-action py-3 border-0">
                    <i class="fa-solid fa-lock me-2 text-muted"></i> Password & Security
                </a>
                <a href="{{ route('orders.index') }}" class="list-group-item list-group-item-action py-3 border-0">
                    <i class="fa-solid fa-receipt me-2 text-muted"></i> My Orders
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div id="profile" class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white p-4 border-0 border-bottom">
                <h5 class="fw-bold mb-0">Profile Information</h5>
                <p class="text-muted small mb-0">Update your account's profile information and email address.</p>
            </div>
            <div class="card-body p-4">
                <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('patch')

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Full Name</label>
                            <input name="name" type="text" class="form-control rounded-3" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Email Address</label>
                            <input name="email" type="email" class="form-control rounded-3" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Save Profile Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div id="security" class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white p-4 border-0 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0">Security Settings</h5>
                    <p class="text-muted small mb-0">Manage your password and account security preferences.</p>
                </div>
            </div>
            <div class="card-body p-4">
                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="row g-3">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Current Password</label>
                            <input name="current_password" type="password" class="form-control rounded-3" required autocomplete="current-password">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">New Password</label>
                            <input name="password" type="password" class="form-control rounded-3" required autocomplete="new-password">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold small">Confirm Password</label>
                            <input name="password_confirmation" type="password" class="form-control rounded-3" required autocomplete="new-password">
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">Update Password</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
