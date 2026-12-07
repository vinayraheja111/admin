@extends('layouts.owner')

@section('title', 'Owner Dashboard')
@section('page-heading', 'Restaurant Owner Dashboard')
@section('page-description', 'Manage your assigned restaurant branches')

@section('content')

<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Total Branches</h6>
                <h2>{{ $totalBranches }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Active Branches</h6>
                <h2>{{ $activeBranches }}</h2>
            </div>
        </div>
    </div>

</div>

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">My Branches</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Branch Name</th>
                        <th>Branch Code</th>
                        <th>City</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($branches as $branch)
                        <tr>
                            <td>{{ $branch->branch_name }}</td>
                            <td>{{ $branch->branch_code }}</td>
                            <td>{{ $branch->city->city_name ?? '-' }}</td>
                            <td>
                                {{ $branch->is_active ? 'Active' : 'Inactive' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                No branches assigned yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection