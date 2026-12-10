@extends('layouts.admin')

@section('title', 'Customer Details')
@section('page-heading', 'Customer Details')
@section('page-description', 'Customer profile and order history')

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.customers.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Customers
    </a>
</div>

<div class="row g-4">

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-4">

                <i class="bi bi-person-circle text-secondary"
                   style="font-size: 75px;"></i>

                <h5 class="mt-3">{{ $customer->name }}</h5>

                <span class="badge bg-success">Customer</span>

                <hr>

                <div class="text-start">
                    <p>
                        <strong>Email:</strong>
                        {{ $customer->email ?? 'N/A' }}
                    </p>

                    <p>
                        <strong>Customer ID:</strong>
                        {{ $customer->id }}
                    </p>

                    <p class="mb-0">
                        <strong>Registered:</strong>
                        {{ $customer->created_at->format('d M Y') }}
                    </p>
                </div>

            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body">
                <small class="text-muted">Total Orders</small>
                <h3 class="fw-bold mt-2">{{ $totalOrders }}</h3>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Order History</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Branch</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>

                                    <td>
                                        {{ $order->branch->branch_name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        ₹{{ number_format($order->total_amount, 2) }}
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </td>

                                    <td>
                                        {{ $order->created_at->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        This customer has not placed any orders yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $orders->links() }}
            </div>

        </div>
    </div>

</div>

@endsection