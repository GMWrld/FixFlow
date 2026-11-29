@extends('layouts.dashboard')

@section('title', 'Requester Dashboard')

@section('page-heading', 'Requester Dashboard')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Welcome, {{ auth()->user()->name }}!</h3>

    <p class="text-muted">
        Manage your property maintenance requests from one place.
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="text-muted">Total Requests</div>
            <div class="metric">{{ $totalRequests }}</div>
            <small class="text-muted">All submitted requests</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="text-muted">Open Requests</div>
            <div class="metric">{{ $openRequests }}</div>
            <small class="text-muted">Awaiting processing</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="text-muted">Resolved Requests</div>
            <div class="metric">{{ $resolvedRequests }}</div>
            <small class="text-muted">Successfully resolved</small>
        </div>
    </div>

</div>

<div class="dashboard-card">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">My Maintenance Requests</h5>
            <p class="text-muted small mb-0">
                Monitor the progress of your requests.
            </p>
        </div>

        <a href="{{ route('requester.requests.create') }}"
           class="btn primary-action">
            + Submit Request
        </a>
    </div>

    @if($requests->isEmpty())

        <div class="text-center py-5">
            <h6 class="text-muted">No maintenance requests yet.</h6>

            <p class="small text-muted">
                Your submitted requests will appear here.
            </p>
        </div>

    @else

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Request</th>
                        <th>Property</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Submitted</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($requests as $request)

                        <tr>
                            <td class="fw-semibold">
                            <a href="{{ route('requester.requests.show', $request->id) }}"
                            class="text-decoration-none text-dark">
                                {{ $request->title }}
                            </a>
                        </td>

                            <td>
                                {{ $request->property->name }}
                            </td>

                            <td>
                                <span class="badge
                                    @if($request->priority === 'urgent') bg-danger
                                    @elseif($request->priority === 'high') bg-warning text-dark
                                    @elseif($request->priority === 'medium') bg-info text-dark
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst($request->priority) }}
                                </span>
                            </td>

                            <td>
                                <span class="badge
                                    @if($request->status === 'open') bg-primary
                                    @elseif($request->status === 'in_progress') bg-warning text-dark
                                    @elseif($request->status === 'resolved') bg-success
                                    @else bg-secondary
                                    @endif">
                                    {{ ucwords(str_replace('_', ' ', $request->status)) }}
                                </span>
                            </td>

                            <td>
                                {{ $request->created_at->format('d M Y') }}
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @endif

</div>

@endsection