@extends('layouts.admin')

@section('title', 'All Orders')
@section('page-heading', 'All Orders')
@section('page-description', 'Manage and monitor orders across all branches')

@section('content')

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">

        <form method="GET" action="{{ route('admin.orders.index') }}">
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="form-label">Order Number</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Search order...">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Branch</label>
                    <select name="branch_id" class="form-select">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                @selected(request('branch_id') == $branch->id)>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Order Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach(['pending', 'accepted', 'preparing', 'ready_for_pickup', 'rejected', 'delivered'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') == $status)>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Order Type</label>
                    <select name="order_type" class="form-select">
                        <option value="">All Types</option>
                        <option value="delivery" @selected(request('order_type') == 'delivery')>Delivery</option>
                        <option value="pickup" @selected(request('order_type') == 'pickup')>Pickup</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.orders.index') }}"
                       class="btn btn-outline-secondary">Reset</a>
                </div>

            </div>
        </form>

    </div>
</div>

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Orders List</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Branch</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="fw-semibold">
                                {{ $order->order_number }}
                            </td>

                            <td>
                                {{ $order->customer->name ?? 'Guest / N/A' }}
                            </td>

                            <td>
                                {{ $order->branch->branch_name ?? 'N/A' }}
                            </td>

                            <td>{{ ucfirst($order->order_type) }}</td>

                            <td>
                                ₹{{ number_format($order->total_amount, 2) }}
                            </td>

                            <td>
                                {{ ucfirst($order->payment_method) }}
                                <br>
                                <small class="text-muted">
                                    {{ ucfirst($order->payment_status) }}
                                </small>
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>

                            <td>
                                {{ $order->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $orders->links() }}

    </div>
</div>

@endsection