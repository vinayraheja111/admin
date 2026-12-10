@extends('layouts.delivery')

@section('title', 'My Profile')
@section('page-heading', 'My Profile')
@section('page-description', 'Manage your personal and vehicle information')

@section('content')

<div class="row">

    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm text-center p-4">

            <div class="mb-3">
                <i class="bi bi-person-circle text-secondary"
                   style="font-size: 80px;"></i>
            </div>

            <h5>{{ $partner->user->name ?? 'Delivery Partner' }}</h5>

            <span class="badge bg-success">Delivery Partner</span>

            <hr>

            <div class="text-start">
                <p class="mb-2">
                    <strong>City:</strong>
                    {{ $partner->city->city_name ?? 'Not Available' }}
                </p>

                <p class="mb-0">
                    <strong>Status:</strong>
                    {{ $partner->is_online ? 'Online' : 'Offline' }}
                </p>
            </div>

        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Vehicle Information</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('delivery.profile.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Vehicle Type</label>

                        <input type="text"
                               name="vehicle_type"
                               class="form-control @error('vehicle_type') is-invalid @enderror"
                               value="{{ old('vehicle_type', $partner->vehicle_type) }}"
                               placeholder="Example: Bike, Scooter, Car"
                               required>

                        @error('vehicle_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Vehicle Number</label>

                        <input type="text"
                               name="vehicle_number"
                               class="form-control @error('vehicle_number') is-invalid @enderror"
                               value="{{ old('vehicle_number', $partner->vehicle_number) }}"
                               placeholder="Example: HR26AB1234">

                        @error('vehicle_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Update Profile
                    </button>

                </form>

            </div>
        </div>
    </div>

</div>

@endsection