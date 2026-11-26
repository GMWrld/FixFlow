@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Requesters</h2>
            <p class="text-muted mb-0">
                Manage people assigned to your properties.
            </p>
        </div>

        <a href="{{ route('manager.requesters.create') }}" class="btn btn-success">
            <i class="bi bi-person-plus me-1"></i>
            Assign Requester
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if($requesters->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-people text-muted"
                       style="font-size: 3rem;"></i>

                    <h5 class="fw-semibold mt-3">
                        No assigned requesters
                    </h5>

                    <p class="text-muted mb-0">
                        No requesters have been assigned to your properties yet.
                    </p>
                </div>
            @else

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Requester</th>
                                <th>Email Address</th>
                                <th>Assigned Properties</th>
                                <th>Registered</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($requesters as $requester)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $requester->name }}
                                    </td>

                                    <td>{{ $requester->email }}</td>

                                    <td>
                                        @forelse($requester->properties as $property)
                                            <span class="badge bg-success-subtle text-success me-1 mb-1">
                                                {{ $property->name }}
                                            </span>
                                        @empty
                                            <span class="text-muted">None</span>
                                        @endforelse
                                    </td>

                                    <td>
                                        {{ $requester->created_at->format('d M Y') }}
                                    </td>

                                    <td class="text-end">
                                        @foreach($requester->properties as $property)
                                            <form action="{{ route('manager.requesters.destroy', [
                                                    'requester' => $requester->id,
                                                    'property' => $property->id
                                                ]) }}"
                                                method="POST"
                                                class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger mb-1"
                                                        onclick="return confirm('Remove {{ $requester->name }} from {{ $property->name }}?')">
                                                    Remove from {{ $property->name }}
                                                </button>

                                            </form>
                                        @endforeach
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