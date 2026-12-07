@extends('layouts.owner')

@section('title', 'My Branches')
@section('page-heading', 'My Branches')
@section('page-description', 'View all your assigned restaurant branches')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Branch Name</th>
                        <th>Branch Code</th>
                        <th>City</th>
                        <th>State</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Orders</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($branches as $branch)
                        <tr>
                            <td>{{ $branches->firstItem() + $loop->index }}</td>
                            <td>{{ $branch->branch_name }}</td>
                            <td>{{ $branch->branch_code }}</td>
                            <td>{{ $branch->city->city_name ?? '-' }}</td>
                            <td>{{ $branch->city->state->state_name ?? '-' }}</td>
                            <td>{{ $branch->phone }}</td>
                            <td>
                                @if($branch->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">Coming Soon</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                No branches assigned to you.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $branches->links() }}

    </div>
</div>

@endsection