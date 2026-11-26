@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('manager.requesters.index') }}"
           class="text-decoration-none text-success">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Requesters
        </a>

        <h2 class="fw-bold mt-3 mb-1">Assign Requester</h2>

        <p class="text-muted mb-0">
            Assign a registered requester to one of your properties.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if($requesters->isEmpty())
                <div class="alert alert-warning">
                    No registered requesters are available yet.
                </div>
            @elseif($properties->isEmpty())
                <div class="alert alert-warning">
                    You must register a property before assigning requesters.
                </div>
            @else

                <form action="{{ route('manager.requesters.store') }}"
                      method="POST">

                    @csrf

                    <div class="mb-4">
                        <label for="requester_id"
                               class="form-label fw-semibold">
                            Select Requester
                            <span class="text-danger">*</span>
                        </label>

                        <select name="requester_id"
                                id="requester_id"
                                class="form-select @error('requester_id') is-invalid @enderror"
                                required>

                            <option value="">Choose a requester</option>

                            @foreach($requesters as $requester)
                                <option value="{{ $requester->id }}"
                                    {{ old('requester_id') == $requester->id ? 'selected' : '' }}>
                                    {{ $requester->name }} ({{ $requester->email }})
                                </option>
                            @endforeach

                        </select>

                        @error('requester_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="property_id"
                               class="form-label fw-semibold">
                            Select Property
                            <span class="text-danger">*</span>
                        </label>

                        <select name="property_id"
                                id="property_id"
                                class="form-select @error('property_id') is-invalid @enderror"
                                required>

                            <option value="">Choose a property</option>

                            @foreach($properties as $property)
                                <option value="{{ $property->id }}"
                                    {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                    {{ $property->name }} — {{ $property->city }}
                                </option>
                            @endforeach

                        </select>

                        @error('property_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('manager.requesters.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-person-check me-1"></i>
                            Assign Requester
                        </button>

                    </div>

                </form>

            @endif

        </div>
    </div>

</div>
@endsection