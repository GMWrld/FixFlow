
@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Maintenance Request Details</h3>
            <p class="text-muted mb-0">
                Review the submitted maintenance issue.
            </p>
        </div>

        <a href="{{ route('manager.maintenance-requests.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Requests
        </a>
    </div>

    {{-- Request Overview --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <p class="text-muted small mb-1">
                        REQUEST #{{ $maintenanceRequest->id }}
                    </p>

                    <h4 class="fw-bold mb-2">
                        {{ $maintenanceRequest->title }}
                    </h4>
                </div>

                @php
                    $priorityColors = [
                        'urgent' => 'danger',
                        'high' => 'warning',
                        'medium' => 'primary',
                        'low' => 'secondary',
                    ];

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

                <div class="text-end">
                    <span class="badge bg-{{ $priorityColors[$maintenanceRequest->priority] ?? 'secondary' }}-subtle text-{{ $priorityColors[$maintenanceRequest->priority] ?? 'secondary' }} mb-2">
                        {{ ucfirst($maintenanceRequest->priority) }} Priority
                    </span>

                    <br>

                    <span class="badge bg-{{ $statusColors[$maintenanceRequest->status] ?? 'secondary' }}-subtle text-{{ $statusColors[$maintenanceRequest->status] ?? 'secondary' }}">
                        {{ $statusLabels[$maintenanceRequest->status] ?? ucfirst($maintenanceRequest->status) }}
                    </span>
                </div>
            </div>

            <hr>

            <h6 class="fw-bold mb-3">Issue Description</h6>

            <p class="text-muted mb-0" style="white-space: pre-line;">
                {{ $maintenanceRequest->description }}
            </p>

        </div>
    </div>

    {{-- Property and Requester Information --}}
    <div class="row g-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">Property Information</h5>

                    <p class="text-muted small mb-1">Property Name</p>
                    <p class="fw-semibold mb-3">
                        {{ $maintenanceRequest->property->name }}
                    </p>

                    <p class="text-muted small mb-1">Address</p>
                    <p class="fw-semibold mb-3">
                        {{ $maintenanceRequest->property->address }}
                    </p>

                    <p class="text-muted small mb-1">City</p>
                    <p class="fw-semibold mb-0">
                        {{ $maintenanceRequest->property->city ?? 'Not specified' }}
                    </p>

                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">Requester Information</h5>

                    <p class="text-muted small mb-1">Full Name</p>
                    <p class="fw-semibold mb-3">
                        {{ $maintenanceRequest->requester->name }}
                    </p>

                    <p class="text-muted small mb-1">Email Address</p>
                    <p class="fw-semibold mb-3">
                        {{ $maintenanceRequest->requester->email }}
                    </p>

                    <p class="text-muted small mb-1">Date Submitted</p>
                    <p class="fw-semibold mb-0">
                        {{ $maintenanceRequest->created_at->format('d M Y, h:i A') }}
                    </p>

                </div>
            </div>
        </div>

    </div>

    {{-- Response Information --}}
    <div class="card border-0 shadow-sm rounded-3 mt-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Response Information</h5>

            <p class="text-muted small mb-1">First Response</p>

            @if($maintenanceRequest->first_response_at)
                <p class="fw-semibold text-success mb-0">
                    {{ $maintenanceRequest->first_response_at->format('d M Y, h:i A') }}
                </p>
            @else
                <p class="text-muted mb-0">
                    No response recorded yet.
                </p>
            @endif

            <hr>

            <p class="text-muted small mb-1">Resolution Date</p>

            @if($maintenanceRequest->resolved_at)
                <p class="fw-semibold text-success mb-0">
                    {{ $maintenanceRequest->resolved_at->format('d M Y, h:i A') }}
                </p>
            @else
                <p class="text-muted mb-0">
                    This request has not been resolved.
                </p>
            @endif

        </div>
    </div>

</div>
@endsection
