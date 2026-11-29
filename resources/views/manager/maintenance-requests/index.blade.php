
@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Maintenance Requests</h3>
            <p class="text-muted mb-0">
                Manage and monitor maintenance requests across your properties.
            </p>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Requests</p>
                    <h3 class="fw-bold mb-0">
                        {{ $maintenanceRequests->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <p class="text-muted mb-1">Open</p>
                    <h3 class="fw-bold text-primary mb-0">
                        {{ $maintenanceRequests->where('status', 'open')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <p class="text-muted mb-1">In Progress</p>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ $maintenanceRequests->where('status', 'in_progress')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <p class="text-muted mb-1">Resolved</p>
                    <h3 class="fw-bold text-success mb-0">
                        {{ $maintenanceRequests->where('status', 'resolved')->count() }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Maintenance Requests Table --}}
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-1">All Maintenance Requests</h5>
            <p class="text-muted small mb-0">
                Requests submitted by people assigned to your properties.
            </p>
        </div>

        <div class="card-body px-4">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($maintenanceRequests->isEmpty())

                <div class="text-center py-5">
                    <h6 class="fw-semibold">No maintenance requests yet</h6>
                    <p class="text-muted mb-0">
                        Maintenance requests submitted for your properties will appear here.
                    </p>
                </div>

            @else

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>REQUEST</th>
                                <th>PROPERTY</th>
                                <th>REQUESTER</th>
                                <th>PRIORITY</th>
                                <th>STATUS</th>
                                <th>RESPONSE SLA</th>
                                <th>DATE SUBMITTED</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($maintenanceRequests as $request)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">
                                            {{ $request->title }}
                                        </span>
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
                                        @if($request->response_overdue)
                                            @php
                                                $overdueHours = intdiv($request->response_overdue_minutes, 60);
                                                $overdueMinutes = $request->response_overdue_minutes % 60;
                                            @endphp

                                            <span class="badge bg-danger-subtle text-danger">
                                                <i class="bi bi-exclamation-triangle me-1"></i>
                                                Overdue
                                            </span>

                                            <div class="small text-danger mt-1">
                                                {{ $overdueHours }}h {{ $overdueMinutes }}m late
                                            </div>

                                        @elseif($request->first_response_at)
                                            <span class="badge bg-success-subtle text-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Responded
                                            </span>

                                        @elseif($request->status === 'closed')
                                            <span class="badge bg-secondary-subtle text-secondary">
                                                Closed
                                            </span>

                                        @else
                                            <span class="badge bg-success-subtle text-success">
                                                Within SLA
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $request->created_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        <a href="{{ route('manager.maintenance-requests.show', $request->id) }}"
                                        class="btn btn-sm btn-outline-success">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
