
@extends('layouts.admin')

@section('title', 'States')
@section('page-heading', 'State Management')
@section('page-description', 'Manage states for your restaurant locations')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">All States</h5>

    <a href="{{ route('admin.states.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg"></i> Add State
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>State Name</th>
                        <th>Total Cities</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($states as $state)
                        <tr>
                            <td>{{ $states->firstItem() + $loop->index }}</td>

                            <td>{{ $state->state_name }}</td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $state->cities_count }}
                                </span>
                            </td>

                            <td>
                                @if($state->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.states.edit', $state->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.states.destroy', $state->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this state?')">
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
                            <td colspan="5" class="text-center text-muted py-4">
                                No states found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $states->links() }}

    </div>
</div>

@endsection
