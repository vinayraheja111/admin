
@extends('layouts.admin')

@section('title', 'Restaurant Owners')
@section('page-heading', 'Restaurant Owners')
@section('page-description', 'Manage all your restaurant owners')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">All Owners</h5>

    <a href="{{ route('admin.owners.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> Add Owner
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Owner</th>
                        <th>Email</th>
                        <th>Assigned Branches</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($owners as $owner)
                        <tr>
                            <td>{{ $owners->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $owner->name }}</strong>
                            </td>

                            <td>{{ $owner->email }}</td>

                            <td>
                                @forelse($owner->branches as $branch)
                                    <span class="badge bg-light text-dark mb-1">
                                        {{ $branch->branch_name }}
                                    </span>
                                @empty
                                    <span class="text-muted">No branch assigned</span>
                                @endforelse
                            </td>

                            <td>
                                @if($owner->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.owners.edit', $owner->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.owners.destroy', $owner->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this owner?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No restaurant owners found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $owners->links() }}

    </div>
</div>

@endsection
