
@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Maintenance Request Details</h3>
            <p class="text-muted mb-0">
                Track the progress of your maintenance request.
            </p>
        </div>

        <a href="{{ route('requester.requests.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to My Requests
        </a>
    </div>

    {{-- Request Overview --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted small mb-1">
                        REQUEST #{{ $maintenanceRequest->id }}
                    </p>

                    <h4 class="fw-bold mb-2">
                        {{ $maintenanceRequest->title }}
                    </h4>

                    <p class="text-muted mb-0">
                        Submitted:
                        {{ $maintenanceRequest->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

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

                    $priorityColors = [
                        'urgent' => 'danger',
                        'high' => 'warning',
                        'medium' => 'primary',
                        'low' => 'secondary',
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

    {{-- Property Information --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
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

    {{-- Request Activity History --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-clock-history me-2"></i>
                Request Activity History
            </h5>

            @php
                $activityStyles = [
                    'submitted' => [
                        'icon' => 'bi-file-earmark-plus',
                        'color' => 'primary',
                        'label' => 'Request Submitted',
                    ],
                    'acknowledged' => [
                        'icon' => 'bi-check-circle',
                        'color' => 'success',
                        'label' => 'Acknowledged',
                    ],
                    'work_started' => [
                        'icon' => 'bi-play-circle',
                        'color' => 'info',
                        'label' => 'Work Started',
                    ],
                    'resolved' => [
                        'icon' => 'bi-check-circle-fill',
                        'color' => 'success',
                        'label' => 'Resolved',
                    ],
                    'resolution_rejected' => [
                        'icon' => 'bi-exclamation-triangle',
                        'color' => 'danger',
                        'label' => 'Resolution Rejected',
                    ],
                    'confirmed' => [
                        'icon' => 'bi-shield-check',
                        'color' => 'success',
                        'label' => 'Resolution Confirmed',
                    ],
                ];
            @endphp

            @forelse($maintenanceRequest->updates as $update)

                @php
                    $style = $activityStyles[$update->action] ?? [
                        'icon' => 'bi-clock-history',
                        'color' => 'secondary',
                        'label' => ucwords(str_replace('_', ' ', $update->action)),
                    ];
                @endphp

                <div class="d-flex gap-3 mb-4">

                    <div>
                        <span class="badge bg-{{ $style['color'] }} rounded-circle p-2">
                            <i class="bi {{ $style['icon'] }}"></i>
                        </span>
                    </div>

                    <div class="flex-grow-1">

                        <div class="d-flex justify-content-between flex-wrap">
                            <p class="fw-semibold mb-1">
                                {{ $style['label'] }}
                            </p>

                            <small class="text-muted">
                                {{ $update->created_at->format('d M Y, h:i A') }}
                            </small>
                        </div>

                        <p class="text-muted small mb-2">
                            By: {{ $update->user->name ?? 'System' }}
                        </p>

                        @if($update->description)
                            <p class="mb-0 text-muted"
                               style="white-space: pre-line;">
                                {{ $update->description }}
                            </p>
                        @endif

                    </div>

                </div>

            @empty

                <p class="text-muted mb-0">
                    No activity has been recorded for this request yet.
                </p>

            @endforelse

        </div>
    </div>

</div>
@endsection
