@extends('layouts.isdn')

@section('content')
    <h1 class="h4 mb-3">{{ isset($outlet) ? 'Edit Sub Outlet' : 'Add Sub Outlet' }}</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ isset($outlet) ? route('outlets.update', $outlet) : route('outlets.store') }}" method="POST">
                @csrf
                @if(isset($outlet))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label">Outlet Code</label>
                    <input type="text" name="code" class="form-control" value="{{ old('code', $outlet->code ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $outlet->name ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Location (Optional)</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location', $outlet->location ?? '') }}">
                </div>

                <button class="btn btn-primary">{{ isset($outlet) ? 'Update Outlet' : 'Create Outlet' }}</button>
                <a href="{{ route('outlets.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
@endsection
