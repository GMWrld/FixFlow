
@extends('layouts.dashboard')

@section('title', 'My Maintenance Requests')

@section('page-heading', 'My Maintenance Requests')

@section('content')

{{-- Page Heading --}}
<div class="mb-4">
    <h3 class="fw-bold">My Maintenance Requests</h3>

    <p class="text-muted">
        View, search and track all maintenance requests you have submitted.
    </p>
</div>

{{-- Request Summary --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="text-muted">Total Requests</div>
            <div class="metric">{{ $maintenanceRequests->total() }}</div>
            <small class="text-muted">Your submissions</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="text-muted">Open</div>
            <div class="metric text-primary">
                {{ auth()->user()->maintenanceRequests()->where('status', 'open')->count() }}
            </div>
            <small class="text-muted">Awaiting processing</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="text-muted">In Progress</div>
            <div class="metric text-warning">
                {{ auth()->user()->maintenanceRequests()->where('status', 'in_progress')->count() }}
            </div>
            <small class="text-muted">Being handled</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="text-muted">Resolved</div>
            <div class="metric text-success">
                {{ auth()->user()->maintenanceRequests()->where('status', 'resolved')->count() }}
            </div>
            <small class="text-muted">Successfully resolved</small>
        </div>
    </div>

</div>

{{-- Search and Filters --}}
<div class="dashboard-card mb-4">

    <form method="GET" action="{{ route('requester.requests.index') }}">

        <div class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="form-label fw-semibold">Search Requests</label>

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search by request title..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Filter by Status</label>

                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Filter by Priority</label>

                <select name="priority" class="form-select">
                    <option value="">All Priorities</option>
                    <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                    <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-success w-100">
                    Filter
                </button>

                <a href="{{ route('requester.requests.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </div>

    </form>

</div>

{{-- Requests Table --}}
<div class="dashboard-card">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h5 class="fw-bold mb-1">All My Requests</h5>

            <p class="text-muted small mb-0">
                Your maintenance request history.
            </p>
        </div>

        <a href="{{ route('requester.requests.create') }}"
           class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i>
            Submit Request
        </a>

    </div>

    <div class="table-responsive">

        
    <table class="table align-middle">

        <thead>
            <tr>
                <th>Reference</th>
                <th>Request</th>
                <th>Property</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Date Submitted</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @forelse($maintenanceRequests as $request)

                <tr>

                    <td>{{ $request->id }}</td>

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
                        {{ $request->created_at->format('d M Y') }}
                    </td>

                    <td>
                        @if ($request->status === 'resolved')

                            <div class="d-flex flex-column gap-2">

                                <form action="{{ route('requester.requests.confirm-resolution', $request->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure the maintenance issue has been fixed?');">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-success btn-sm text-nowrap">
                                        <i class="bi bi-check-circle"></i>
                                        Confirm Resolution
                                    </button>
                                </form>

                                <details>
                                    <summary class="btn btn-outline-danger btn-sm text-nowrap">
                                        <i class="bi bi-exclamation-circle"></i>
                                        Report Unresolved
                                    </summary>

                                    <form action="{{ route('requester.requests.reject-resolution', $request->id) }}"
                                        method="POST"
                                        class="mt-2">
                                        @csrf
                                        @method('PATCH')

                                        <textarea name="resolution_feedback"
                                                class="form-control form-control-sm mb-2"
                                                rows="3"
                                                minlength="10"
                                                maxlength="2000"
                                                required
                                                placeholder="Please explain why the issue is still unresolved..."></textarea>

                                        @error('resolution_feedback')
                                            <div class="text-danger small mb-2">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Submit Feedback
                                        </button>
                                    </form>
                                </details>

                            </div>

                        @elseif ($request->status === 'closed')

                            <span class="text-success small">
                                <i class="bi bi-check-circle-fill"></i>
                                Completed
                            </span>

                        @else

                            <span class="text-muted small">—</span>

                        @endif
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        No maintenance requests found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $maintenanceRequests->links() }}
    </div>

</div>

@endsection
