
@extends('layouts.dashboard')

@section('title', 'Property Manager Dashboard')

@section('page-heading', 'Property Manager Dashboard')

@section('content')

{{-- Welcome Section --}}
<div class="mb-4">
    <h3 class="fw-bold">
        Welcome, {{ auth()->user()->name }}!
    </h3>

    <p class="text-muted">
        Monitor properties, requesters and maintenance activities.
    </p>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">

    <div class="col-md-4 col-lg-2">
        <div class="dashboard-card">
            <div class="text-muted">Properties</div>
            <div class="metric">{{ $totalProperties }}</div>
            <small class="text-muted">Managed properties</small>
        </div>
    </div>

    <div class="col-md-4 col-lg-2">
        <div class="dashboard-card">
            <div class="text-muted">Requesters</div>
            <div class="metric">{{ $totalRequesters }}</div>
            <small class="text-muted">Assigned requesters</small>
        </div>
    </div>

    <div class="col-md-4 col-lg-2">
        <div class="dashboard-card">
            <div class="text-muted">Total Requests</div>
            <div class="metric">{{ $totalRequests }}</div>
            <small class="text-muted">All submissions</small>
        </div>
    </div>

    <div class="col-md-4 col-lg-2">
        <div class="dashboard-card">
            <div class="text-muted">Open</div>
            <div class="metric text-primary">{{ $openRequests }}</div>
            <small class="text-muted">Awaiting processing</small>
        </div>
    </div>

    <div class="col-md-4 col-lg-2">
        <div class="dashboard-card">
            <div class="text-muted">In Progress</div>
            <div class="metric text-warning">{{ $inProgressRequests }}</div>
            <small class="text-muted">Being handled</small>
        </div>
    </div>

    <div class="col-md-4 col-lg-2">
        <div class="dashboard-card">
            <div class="text-muted">Resolved</div>
            <div class="metric text-success">{{ $resolvedRequests }}</div>
            <small class="text-muted">Successfully resolved</small>
        </div>
    </div>

</div>

{{-- Recent Maintenance Requests --}}
<div class="dashboard-card">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h5 class="fw-bold mb-1">Recent Maintenance Requests</h5>

            <p class="text-muted small mb-0">
                Review and monitor recently submitted requests.
            </p>
        </div>

        <a href="{{ route('manager.maintenance-requests.index') }}"
           class="btn btn-outline-success btn-sm">
            View All
        </a>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Request</th>
                    <th>Property</th>
                    <th>Requester</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentRequests as $request)

                    <tr>
                        <td>#{{ $request->id }}</td>

                        <td class="fw-semibold">
                            {{ $request->title }}
                        </td>

                        <td>
                            {{ $request->property->name }}
                        </td>

                        <td>
                            {{ $request->requester->name }}
                        </td>

                        <td>
                            @php
                                $priorityColors = [
                                    'urgent' => 'danger',
                                    'high' => 'warning',
                                    'medium' => 'primary',
                                    'low' => 'secondary',
                                ];
                            @endphp

                            <span class="badge bg-{{ $priorityColors[$request->priority] ?? 'secondary' }}-subtle text-{{ $priorityColors[$request->priority] ?? 'secondary' }}">
                                {{ ucfirst($request->priority) }}
                            </span>
                        </td>

                        <td>
                            @php
                                $statusLabels = [
                                    'open' => 'Open',
                                    'in_progress' => 'In Progress',
                                    'resolved' => 'Resolved',
                                    'closed' => 'Closed',
                                ];

                                $statusColors = [
                                    'open' => 'primary',
                                    'in_progress' => 'warning',
                                    'resolved' => 'success',
                                    'closed' => 'secondary',
                                ];
                            @endphp

                            <span class="badge bg-{{ $statusColors[$request->status] ?? 'secondary' }}-subtle text-{{ $statusColors[$request->status] ?? 'secondary' }}">
                                {{ $statusLabels[$request->status] ?? ucfirst($request->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('manager.maintenance-requests.show', $request->id) }}"
                               class="btn btn-sm btn-outline-success">
                                View
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No maintenance requests available.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
