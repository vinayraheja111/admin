
@extends('layouts.owner')

@section('title', 'Orders')
@section('page-heading', 'Orders Management')
@section('page-description', 'Manage and track orders from all your branches')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3 mb-4">

    @php
        $stats = [
            ['title' => 'Pending Orders', 'count' => $pendingCount, 'icon' => 'bi-hourglass-split', 'color' => 'warning', 'status' => 'pending'],
            ['title' => 'Accepted Orders', 'count' => $acceptedCount, 'icon' => 'bi-check-circle', 'color' => 'primary', 'status' => 'accepted'],
            ['title' => 'Preparing Orders', 'count' => $preparingCount, 'icon' => 'bi-fire', 'color' => 'info', 'status' => 'preparing'],
            ['title' => 'Delivered Orders', 'count' => $completedCount, 'icon' => 'bi-bag-check', 'color' => 'success', 'status' => 'delivered'],
        ];
    @endphp

    @foreach($stats as $stat)
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('owner.orders.index', ['status' => $stat['status']]) }}"
               class="text-decoration-none text-dark">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">{{ $stat['title'] }}</p>
                            <h3 class="fw-bold mb-0">{{ $stat['count'] }}</h3>
                        </div>
                        <div class="rounded-3 bg-{{ $stat['color'] }} bg-opacity-10 p-3">
                            <i class="bi {{ $stat['icon'] }} text-{{ $stat['color'] }} fs-4"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach

</div>

<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <h5 class="fw-bold mb-0">All Orders</h5>

            <form method="GET" action="{{ route('owner.orders.index') }}" class="d-flex gap-2">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Orders</option>
                    @foreach([
                        'pending',
                        'accepted',
                        'rejected',
                        'preparing',
                        'ready_for_pickup',
                        'picked_up',
                        'delivered',
                        'cancelled'
                    ] as $status)
                        <option value="{{ $status }}"
                            {{ request('status') == $status ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Branch</th>
                        <th>Items</th>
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
                            <td>
                                <strong>{{ $order->order_number }}</strong>
                            </td>

                            <td>
                                {{ $order->customer->name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $order->branch->branch_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $order->items->sum('quantity') }} items
                            </td>

                            <td>
                                <strong>₹{{ number_format($order->total_amount, 2) }}</strong>
                            </td>

                            <td>
                                {{ ucfirst($order->payment_method) }}
                                <br>
                                <small class="text-muted">
                                    {{ ucfirst($order->payment_status) }}
                                </small>
                            </td>

                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'accepted' => 'primary',
                                        'rejected' => 'danger',
                                        'preparing' => 'info',
                                        'ready_for_pickup' => 'secondary',
                                        'picked_up' => 'dark',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                    {{ ucwords(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>

                            <td>
                                {{ $order->created_at->format('d M Y') }}
                                <br>
                                <small class="text-muted">
                                    {{ $order->created_at->format('h:i A') }}
                                </small>
                            </td>

                            <td>
                                <a href="{{ route('owner.orders.show', $order->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-receipt fs-1 d-block mb-2"></i>
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $orders->links() }}
        </div>

    </div>
</div>

@endsection
