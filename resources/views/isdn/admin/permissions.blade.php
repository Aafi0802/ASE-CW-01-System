@extends('layouts.isdn')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Roles & Permissions Matrix</h1>
            <div class="text-muted">High-level access policy for ISDN modules/pages.</div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th style="min-width: 260px">Module / Page</th>
                        <th style="min-width: 240px">Routes</th>
                        @foreach($roles as $slug => $name)
                            <th style="min-width: 180px">{{ $name }}</th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($matrix as $featureName => $row)
                        <tr>
                            <td class="fw-semibold">{{ $featureName }}</td>
                            <td class="text-muted small">
                                @foreach(($row['routes'] ?? []) as $r)
                                    <div>{{ $r }}</div>
                                @endforeach
                            </td>
                            @foreach($roles as $slug => $name)
                                @php($val = $row['access'][$slug] ?? ($row['access']['public'] ?? false ? 'public' : 'deny'))
                                <td>
                                    @if($val === 'deny')
                                        <span class="badge bg-secondary">Denied</span>
                                    @elseif($val === 'public')
                                        <span class="badge bg-info text-dark">Public</span>
                                    @elseif(str_starts_with((string)$val, 'read'))
                                        <span class="badge bg-primary">Read</span>
                                        <span class="text-muted small ms-1">{{ str_replace('read', '', (string)$val) }}</span>
                                    @else
                                        <span class="badge bg-success">Write</span>
                                        <span class="text-muted small ms-1">{{ str_replace('write', '', (string)$val) }}</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

