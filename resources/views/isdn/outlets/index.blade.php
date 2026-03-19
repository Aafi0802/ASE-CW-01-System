@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Sub Outlets</h1>
            <div class="text-muted">Manage regions and fulfillments centers</div>
        </div>
        <a href="{{ route('outlets.create') }}" class="btn btn-primary btn-sm">Add New Outlet</a>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Staff Count</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($outlets as $outlet)
                        <tr>
                            <td class="fw-semibold">{{ $outlet->code }}</td>
                            <td>{{ $outlet->name }}</td>
                            <td>{{ $outlet->location ?? '-' }}</td>
                            <td><span class="badge bg-secondary">{{ $outlet->users_count }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('outlets.edit', $outlet) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('outlets.destroy', $outlet) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this outlet?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
