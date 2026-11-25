@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('manager.properties.index') }}"
           class="text-decoration-none text-success">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Properties
        </a>

        <h2 class="fw-bold mt-3 mb-1">Edit Property</h2>

        <p class="text-muted mb-0">
            Update the details of {{ $property->name }}.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('manager.properties.update', $property) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">
                        Property Name <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $property->name) }}"
                           required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label fw-semibold">
                        Property Address <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="address"
                           id="address"
                           class="form-control @error('address') is-invalid @enderror"
                           value="{{ old('address', $property->address) }}"
                           required>

                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="city" class="form-label fw-semibold">
                        City
                    </label>

                    <input type="text"
                           name="city"
                           id="city"
                           class="form-control @error('city') is-invalid @enderror"
                           value="{{ old('city', $property->city) }}">

                    @error('city')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">
                        Description
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $property->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('manager.properties.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success">
                        Update Property
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection