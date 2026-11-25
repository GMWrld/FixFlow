
@extends('layouts.dashboard')

@section('title', 'Property Manager Dashboard')

@section('page-heading', 'Property Manager Dashboard')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">
        Welcome, {{ auth()->user()->name }}!
    </h3>

    <p class="text-muted">
        Monitor properties, requesters and maintenance activities.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="text-muted">Properties</div>
            <div class="metric">0</div>
            <small class="text-muted">Managed properties</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="text-muted">Requesters</div>
            <div class="metric">0</div>
            <small class="text-muted">Registered requesters</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="text-muted">Maintenance Requests</div>
            <div class="metric">0</div>
            <small class="text-muted">Total requests</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="text-muted">Overdue Requests</div>
            <div class="metric">0</div>
            <small class="text-muted">Require attention</small>
        </div>
    </div>

</div>

<div class="dashboard-card">

    <h5 class="fw-bold mb-1">Recent Maintenance Requests</h5>

    <p class="text-muted small">
        Review and monitor recently submitted requests.
    </p>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Property</th>
                    <th>Requester</th>
                    <th>Priority</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        No maintenance requests available.
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

</div>

@endsection
