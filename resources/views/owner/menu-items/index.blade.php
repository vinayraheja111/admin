
@extends('layouts.owner')

@section('title', 'Menu Management')
@section('page-heading', 'Menu Management')
@section('page-description', 'Manage food items across your branches')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">All Food Items</h5>

    <a href="{{ route('owner.menu-items.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg me-1"></i> Add Food Item
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Image</th>
                    <th>Food Item</th>
                    <th>Branch</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Type</th>
                    <th>Availability</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($menuItems as $item)
                    <tr>
                        <td class="ps-4">
                            @if($item->image)
                                <img src="{{ asset('storage/'.$item->image) }}"
                                     width="50" height="50"
                                     class="rounded-3" style="object-fit:cover">
                            @else
                                <i class="bi bi-image fs-3 text-muted"></i>
                            @endif
                        </td>

                        <td>
                            <strong>{{ $item->item_name }}</strong>
                            <div class="small text-muted">
                                {{ $item->description }}
                            </div>
                        </td>

                        <td>{{ $item->branch?->branch_name ?? 'N/A' }}</td>
                        <td>{{ $item->category?->category_name ?? 'N/A' }}</td>
                        <td class="fw-semibold">₹{{ number_format((float)$item->price, 2) }}</td>

                        <td>
                            @if($item->is_vegetarian)
                                <span class="badge bg-success-subtle text-success">Veg</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">Non-Veg</span>
                            @endif
                        </td>

                        <td>
                            @if($item->is_available)
                                <span class="badge bg-success">Available</span>
                            @else
                                <span class="badge bg-secondary">Unavailable</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('owner.menu-items.edit', $item->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('owner.menu-items.destroy', $item->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this food item?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-egg-fried fs-1 text-muted"></i>
                            <h6 class="mt-2">No Food Items Found</h6>
                            <p class="text-muted">Start adding food items to your menu.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white">
        {{ $menuItems->links() }}
    </div>
</div>

@endsection
