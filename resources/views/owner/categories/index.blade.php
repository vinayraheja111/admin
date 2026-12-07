@extends('layouts.owner')

@section('title', 'Categories')
@section('page-heading', 'Menu Categories')
@section('page-description', 'Manage food categories across your branches')

@section('content')

<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">All Categories</h5>
            <small class="text-muted">Manage your food categories</small>
        </div>

        <a href="{{ route('owner.categories.create') }}" class="btn btn-warning">
            <i class="bi bi-plus-lg me-1"></i> Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Image</th>
                            <th>Category Name</th>
                            <th>Branch</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="ps-4">
                                    @if($category->image)
                                        <img src="{{ asset('storage/'.$category->image) }}"
                                             width="48" height="48"
                                             class="rounded-3"
                                             style="object-fit:cover">
                                    @else
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                                             style="width:48px;height:48px">
                                            <i class="bi bi-image text-muted fs-5"></i>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="fw-semibold">{{ $category->category_name }}</div>
                                    <small class="text-muted">
                                        {{ $category->description ?: 'No description' }}
                                    </small>
                                </td>

                                <td>{{ $category->branch?->branch_name ?? 'N/A' }}</td>

                                <td>
                                    @if($category->is_active)
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3">Active</span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    <a href="{{ route('owner.categories.edit', $category->id) }}"
                                       class="btn btn-sm btn-light text-primary border">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('owner.categories.destroy', $category->id) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this category?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-light text-danger border">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <h6 class="mt-2">No Categories Found</h6>
                                    <p class="text-muted mb-3">Start by adding your first food category.</p>

                                    <a href="{{ route('owner.categories.create') }}" class="btn btn-warning btn-sm">
                                        Add Category
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-0">
            {{ $categories->links() }}
        </div>
    </div>

</div>

@endsection
