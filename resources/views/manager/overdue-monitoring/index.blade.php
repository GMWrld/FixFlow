@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Overdue Monitoring</h4>
            <p class="text-muted mb-0">
                Monitor maintenance requests that have exceeded their first-response SLA.
            </p>
        </div>
        <div class="mt-2 mt-md-0">
            <span class="badge bg-danger-subtle text-danger px-3 py-2">
                <i class="bi bi-exclamation-triangle me-1"></i>
                {{ $overdueRequests->count() }} Overdue Requests
            </span>
        </div>
    </div>

    {{-- Priority Summary Cards --}}
    <div class="row g-3 mb-4">

        @php
            $priorityCards = [
                'urgent' => ['label' => 'Urgent', 'color' => 'danger', 'icon' => 'bi-exclamation-octagon'],
                'high' => ['label' => 'High', 'color' => 'warning', 'icon' => 'bi-exclamation-circle'],
                'medium' => ['label' => 'Medium', 'color' => 'info', 'icon' => 'bi-clock-history'],
                'low' => ['label' => 'Low', 'color' => 'secondary', 'icon' => 'bi-hourglass-split'],
            ];
        @endphp

        @foreach($priorityCards as $priority => $card)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">
                                {{ $card['label'] }} Priority
                            </p>
                            <h3 class="fw-bold mb-0">
                                {{ $overdueByPriority[$priority] }}
                            </h3>
                        </div>
                        <div class="rounded-circle bg-{{ $card['color'] }}-subtle text-{{ $card['color'] }} p-3">
                            <i class="bi {{ $card['icon'] }} fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    {{-- Overdue Requests Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-semibold mb-0">Overdue Maintenance Requests</h5>
            <small class="text-muted">
                Requests awaiting their first manager response beyond the SLA deadline.
            </small>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Reference</th>
                            <th>Request</th>
                            <th>Property</th>
                            <th>Requester</th>
                            <th>Priority</th>
                            <th>SLA Deadline</th>
                            <th>Overdue By</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($overdueRequests as $maintenanceRequest)

                            @php
                                $slaService = app(\App\Services\MaintenanceRequestSlaService::class);
                                $deadline = $slaService->getResponseDeadline($maintenanceRequest);
                                $overdueMinutes = (int) $deadline->diffInMinutes(now());
                                $overdueHours = intdiv($overdueMinutes, 60);
                                $remainingMinutes = $overdueMinutes % 60;

                                $priorityColors = [
                                    'urgent' => 'danger',
                                    'high' => 'warning',
                                    'medium' => 'info',
                                    'low' => 'secondary',
                                ];
                            @endphp

                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ $maintenanceRequest->id }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $maintenanceRequest->title }}
                                    </span>
                                </td>

                                <td>
                                    {{ $maintenanceRequest->property->name }}
                                </td>

                                <td>
                                    {{ $maintenanceRequest->requester->name }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $priorityColors[$maintenanceRequest->priority] ?? 'secondary' }}-subtle text-{{ $priorityColors[$maintenanceRequest->priority] ?? 'secondary' }}">
                                        {{ ucfirst($maintenanceRequest->priority) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $deadline->format('d M Y, H:i') }}
                                </td>

                                <td class="text-danger fw-semibold">
                                    {{ $overdueHours }}h {{ $remainingMinutes }}m
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('manager.maintenance-requests.show', $maintenanceRequest->id) }}"
                                       class="btn btn-sm btn-outline-success">
                                        View Request
                                        <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-check-circle text-success fs-1"></i>
                                    <h6 class="fw-semibold mt-3">No Overdue Requests</h6>
                                    <p class="text-muted mb-0">
                                        All outstanding maintenance requests are within their first-response SLA.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <div class="mt-3">
        <small class="text-muted">
            <i class="bi bi-info-circle me-1"></i>
            Response SLA targets: Urgent 4 hours, High 12 hours,
            Medium 24 hours and Low 72 hours.
        </small>
    </div>

</div>
@endsection
