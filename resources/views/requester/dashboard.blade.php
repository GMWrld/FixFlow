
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

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="text-muted">Total Requests</div>
            <div class="metric">0</div>
            <small class="text-muted">All submitted requests</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="text-muted">Open Requests</div>
            <div class="metric">0</div>
            <small class="text-muted">Awaiting processing</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="text-muted">Resolved Requests</div>
            <div class="metric">0</div>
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

        <a href="#" class="btn primary-action">
            + Submit Request
        </a>
    </div>

    <div class="text-center py-5">
        <h6 class="text-muted">No maintenance requests yet.</h6>

        <p class="small text-muted">
            Your submitted requests will appear here.
        </p>
    </div>

</div>

@endsection
