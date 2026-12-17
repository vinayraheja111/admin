@extends('layouts.owner')

@section('title', 'My Banners')
@section('page-heading', 'My Banners')
@section('page-description', 'View all your assigned restaurant banners')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Banner Management</h4>
            <p class="text-muted mb-0">Manage your branch banners</p>
        </div>

        <a href="{{ route('owner.banners.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Banner
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Banner</th>
                        <th>Title</th>
                        <th>Branch</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($banners as $banner)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <img src="{{ asset('storage/'.$banner->image) }}"
                                     width="110"
                                     height="55"
                                     style="object-fit:cover;border-radius:6px;">
                            </td>

                            <td>{{ $banner->title }}</td>

                            <td>{{ $banner->branch->branch_name ?? '-' }}</td>

                            <td>
                                @if($banner->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('owner.banners.edit', $banner->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                    <form action="{{ route('owner.banners.destroy', $banner->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this banner?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No banners found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $banners->links() }}

        </div>
    </div>

</div>

@endsection
