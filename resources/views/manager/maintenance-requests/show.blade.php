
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

                    @if (!$maintenanceRequest->first_response_at)
                        <form action="{{ route('manager.maintenance-requests.acknowledge', $maintenanceRequest->id) }}"
                            method="POST"
                            class="d-inline">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i>
                                Acknowledge Request
                            </button>
                        </form>
                    @else
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i>
                            Acknowledged
                        </span>
                    @endif

                    @if ($maintenanceRequest->first_response_at && $maintenanceRequest->status === 'open')
                        <form action="{{ route('manager.maintenance-requests.start-work', $maintenanceRequest->id) }}"
                            method="POST"
                            class="mt-2">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-play-circle"></i>
                                Start Work
                            </button>
                        </form>
                    @endif

                    @if ($maintenanceRequest->status === 'in_progress')
                        <form action="{{ route('manager.maintenance-requests.resolve', $maintenanceRequest->id) }}"
                            method="POST"
                            class="mt-2">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i>
                                Resolve Request
                            </button>
                        </form>
                    @endif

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

            {{-- First Response SLA Information --}}
            @if(!$maintenanceRequest->first_response_at && $maintenanceRequest->status !== 'closed')

                @if($responseOverdue)

                    @php
                        $overdueHours = intdiv($overdueMinutes, 60);
                        $overdueRemainingMinutes = $overdueMinutes % 60;
                    @endphp

                    <div class="alert alert-danger border-0 mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    First Response SLA Breached
                                </h6>

                                <p class="mb-2">
                                    This request has exceeded its first-response deadline.
                                </p>

                                <div class="small">
                                    <strong>SLA Deadline:</strong>
                                    {{ $responseDeadline->format('d M Y, h:i A') }}
                                    <br>

                                    <strong>Overdue By:</strong>
                                    {{ $overdueHours }}h {{ $overdueRemainingMinutes }}m
                                </div>
                            </div>
                        </div>
                    </div>

                @else

                    @php
                        $remainingMinutes = max(
                            0,
                            (int) ceil($remainingResponseHours * 60)
                        );

                        $remainingHours = intdiv($remainingMinutes, 60);
                        $remainingMinutesPart = $remainingMinutes % 60;
                    @endphp

                    <div class="alert alert-success border-0 mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-clock-history fs-4 me-3"></i>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    First Response Within SLA
                                </h6>

                                <p class="mb-2">
                                    This request is still within its response deadline.
                                </p>

                                <div class="small">
                                    <strong>SLA Deadline:</strong>
                                    {{ $responseDeadline->format('d M Y, h:i A') }}
                                    <br>

                                    <strong>Time Remaining:</strong>
                                    {{ $remainingHours }}h {{ $remainingMinutesPart }}m
                                </div>
                            </div>
                        </div>
                    </div>

                @endif

            @endif

            <hr>

            <h6 class="fw-bold mb-3">Issue Description</h6>

            <p class="text-muted mb-0" style="white-space: pre-line;">
                {{ $maintenanceRequest->description }}
            </p>

            @if ($maintenanceRequest->resolution_rejected_at)

            <hr class="my-4">

            <div class="alert alert-warning border-0 mb-0">

                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>

                    <h6 class="fw-bold mb-0">
                        Requester Feedback
                    </h6>

                    <span class="badge bg-danger ms-auto">
                        Resolution Rejected
                    </span>
                </div>

                <p class="text-muted small mb-1">
                    Rejection Date
                </p>

                <p class="fw-semibold mb-3">
                    {{ $maintenanceRequest->resolution_rejected_at->format('d M Y, h:i A') }}
                </p>

                <p class="text-muted small mb-1">
                    Reason Provided
                </p>

                <p class="mb-2" style="white-space: pre-line;">
                    {{ $maintenanceRequest->resolution_feedback }}
                </p>

                @if ($maintenanceRequest->status === 'in_progress')
                    <div class="small fw-semibold text-danger mt-3">
                        <i class="bi bi-arrow-repeat me-1"></i>
                        The requester reports that the issue is still unresolved.
                        Further maintenance work is required.
                    </div>
                @endif

            </div>

        @endif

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


{{-- Request Activity History --}}
<div class="card border-0 shadow-sm rounded-3 mt-4">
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

@endsection
