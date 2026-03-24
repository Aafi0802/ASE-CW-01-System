@extends('layouts.isdn')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 mt-2">
    <div>
        <h2 class="fw-bold mb-1 text-dark">Identity & Access</h2>
        <p class="text-muted small mb-0">Management of all system users, RDC staff, and retailers</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
        <i class="fa-solid fa-user-plus me-2"></i> Register New User
    </a>
</div>

<div class="row g-4">
     <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden rounded-4">
            <div class="card-header bg-white p-4 border-0 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
                <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-pill bg-light border-0 px-3 shadow-none" placeholder="Search accounts...">
                    <select name="role" class="form-select rounded-pill bg-light border-0 shadow-none" onchange="this.form.submit()">
                        <option value="">All Roles</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->slug }}" @selected(request('role') == $role->slug)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="ps-4 py-3">ACCOUNT IDENTITY</th>
                                <th>ROLE ASSIGNMENT</th>
                                <th>CENTER AFFILIATION</th>
                                <th class="text-end pe-4">MANAGEMENT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle me-3">
                                                <i class="fa-solid fa-user"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark mb-0 text-truncate" style="max-width: 200px;">{{ $user->name }}</div>
                                                <div class="text-muted small">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge border border-2 px-3 py-1 rounded-pill 
                                            @if($user->primaryRole?->slug == 'admin') border-danger text-danger bg-danger bg-opacity-10
                                            @elseif($user->primaryRole?->slug == 'customer') border-info text-info bg-info bg-opacity-10
                                            @else border-primary text-primary bg-primary bg-opacity-10 @endif">
                                            {{ $user->primaryRole?->name ?? 'None' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($user->rdcCenter)
                                            <div class="fw-bold small text-dark"><i class="fa-solid fa-warehouse me-2 text-muted"></i>{{ $user->rdcCenter->code }}</div>
                                            <div class="text-muted small">{{ $user->rdcCenter->region }}</div>
                                        @else
                                            <span class="text-muted italic small">HO / Administrative</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group rounded-pill border overflow-hidden shadow-sm">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-white border-0 px-3 py-2">
                                                <i class="fa-solid fa-pen text-primary"></i>
                                            </a>
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Security Check: Deactivating user access. Proceed?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-white border-0 px-3 py-2 border-start">
                                                    <i class="fa-solid fa-trash text-danger"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-5">No records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
     </div>
</div>
@endsection
