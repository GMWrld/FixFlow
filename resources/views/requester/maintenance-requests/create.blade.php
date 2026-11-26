@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Submit Maintenance Request</h2>
        <p class="text-muted mb-0">
            Report a maintenance issue at one of your assigned properties.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if($properties->isEmpty())

                <div class="alert alert-warning mb-0">
                    You are not currently assigned to any property.
                    Please contact your property manager.
                </div>

            @else

                <form action="{{ route('requester.requests.store') }}"
                      method="POST">

                    @csrf

                    <div class="mb-4">
                        <label for="property_id" class="form-label fw-semibold">
                            Property <span class="text-danger">*</span>
                        </label>

                        <select name="property_id"
                                id="property_id"
                                class="form-select @error('property_id') is-invalid @enderror"
                                required>

                            <option value="">Select your property</option>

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

                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold">
                            Request Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="e.g. Water leakage in bathroom"
                               maxlength="255"
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">
                            Description <span class="text-danger">*</span>
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="5"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Describe the maintenance issue in detail..."
                                  required>{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="priority" class="form-label fw-semibold">
                            Priority <span class="text-danger">*</span>
                        </label>

                        <select name="priority"
                                id="priority"
                                class="form-select @error('priority') is-invalid @enderror"
                                required>

                            <option value="">Select priority</option>

                            <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>
                                Urgent
                            </option>

                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>
                                High
                            </option>

                            <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>
                                Medium
                            </option>

                            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>
                                Low
                            </option>

                        </select>

                        @error('priority')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('requester.dashboard') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-success">
                            Submit Request
                        </button>

                    </div>

                </form>

            @endif

        </div>
    </div>

</div>
@endsection