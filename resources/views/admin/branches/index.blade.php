
@extends('layouts.admin')

@section('title', 'Branches')

@section('page-heading', 'Branches Management')

@section('page-description', 'Manage all your restaurant branches')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Branches Management</h3>
            <p class="text-muted">Manage all your restaurant branches</p>
        </div>

        <a href="{{ route('admin.branches.create') }}" class="btn btn-warning text-white">
            <i class="bi bi-plus-circle me-1"></i> Add New Branch
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Please check the form errors.
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Branch</th>
                            <th>Code</th>
                            <th>Phone</th>
                            <th>Delivery Radius</th>
                            <th>Status</th>
                            <th>Orders</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($branches as $branch)
                            <tr>
                                <td>{{ $branches->firstItem() + $loop->index }}</td>

                                <td>
                                    <strong>{{ $branch->branch_name }}</strong>
                                    <div class="small text-muted">
                                        {{ $branch->address }}
                                    </div>
                                </td>

                                <td>{{ $branch->branch_code }}</td>
                                <td>{{ $branch->phone }}</td>
                                <td>{{ $branch->delivery_radius_km }} KM</td>

                                <td>
                                    @if($branch->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $branch->accepting_orders ? 'Accepting' : 'Paused' }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.branches.edit', $branch->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.branches.destroy', $branch->id) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this branch?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    No branches found. Add your first branch.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $branches->links() }}

        </div>
    </div>

</div>

@endsection
