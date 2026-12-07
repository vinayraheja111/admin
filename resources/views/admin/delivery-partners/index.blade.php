@extends('layouts.admin')

@section('title', 'Delivery Partners')
@section('page-heading', 'Delivery Partners')
@section('page-description', 'Manage all registered delivery partners')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Delivery Partners</h5>

        <a href="{{ route('admin.delivery-partners.create') }}" class="btn btn-primary">
            + Add Partner
        </a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Vehicle</th>
                        <th>Vehicle Number</th>
                        <th>Online</th>
                        <th>Available</th>
                        <th>Account</th>
                        <th>Last Location Update</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($partners as $partner)
                        <tr>
                            <td>{{ $partners->firstItem() + $loop->index }}</td>
                            <td>{{ $partner->user->name ?? 'N/A' }}</td>
                            <td>{{ $partner->user->email ?? 'N/A' }}</td>
                            <td>{{ $partner->vehicle_type ?? '-' }}</td>
                            <td>{{ $partner->vehicle_number ?? '-' }}</td>

                            <td>
                                @if($partner->is_online)
                                    <span class="badge bg-success">Online</span>
                                @else
                                    <span class="badge bg-secondary">Offline</span>
                                @endif
                            </td>

                            <td>
                               @if($partner->is_available)
                                    <span class="badge bg-success">Available</span>
                                @else
                                    <span class="badge bg-warning text-dark">Busy</span>
                                @endif
                            </td>

                            <td>
                                {{ ($partner->user->is_active ?? false) ? 'Active' : 'Inactive' }}
                            </td>
                            
                            <td>
                                {{ $partner->last_location_update_at
                                    ? $partner->last_location_update_at->format('d M Y, h:i A')
                                    : 'Not updated' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.delivery-partners.edit', $partner->id) }}"
                                   class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('admin.delivery-partners.destroy', $partner->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this delivery partner?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No delivery partners found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $partners->links() }}
    </div>
</div>

@endsection