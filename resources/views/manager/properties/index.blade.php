@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Properties</h2>
            <p class="text-muted mb-0">
                Manage the properties under your supervision.
            </p>
        </div>

        <a href="{{ route('manager.properties.create') }}"
           class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>
            Add Property
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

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

            @if($properties->isEmpty())
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-buildings text-muted"
                           style="font-size: 3rem;"></i>
                    </div>

                    <h5 class="fw-semibold">No properties yet</h5>

                    <p class="text-muted mb-3">
                        You haven't registered any properties.
                        Start by adding your first property.
                    </p>

                    <a href="{{ route('manager.properties.create') }}"
                       class="btn btn-success">
                        Add Your First Property
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Property Name</th>
                                <th>Address</th>
                                <th>City</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($properties as $property)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $property->name }}
                                    </td>

                                    <td>{{ $property->address }}</td>

                                    <td>{{ $property->city ?? '—' }}</td>

                                    <td class="text-end">
                                        <a href="{{ route('manager.properties.edit', $property) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <form action="{{ route('manager.properties.destroy', $property) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure you want to delete this property?')">
                                                Delete
                                            </button>
                                        </form>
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