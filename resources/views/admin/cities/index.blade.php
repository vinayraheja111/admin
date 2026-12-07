
@extends('layouts.admin')

@section('title', 'Cities')
@section('page-heading', 'City Management')
@section('page-description', 'Manage cities under different states')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">All Cities</h5>

    <a href="{{ route('admin.cities.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> Add City
    </a>
</div>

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

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>City Name</th>
                        <th>State</th>
                        <th>Total Branches</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($cities as $city)
                        <tr>
                            <td>{{ $cities->firstItem() + $loop->index }}</td>

                            <td>{{ $city->city_name }}</td>

                            <td>{{ $city->state->state_name ?? 'N/A' }}</td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $city->branches_count }}
                                </span>
                            </td>

                            <td>
                                @if($city->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.cities.edit', $city->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.cities.destroy', $city->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this city?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No cities found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $cities->links() }}

    </div>
</div>

@endsection
