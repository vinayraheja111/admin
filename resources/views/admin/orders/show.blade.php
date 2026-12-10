@extends('layouts.admin')

@section('title', 'Order Details')
@section('page-heading', 'Order Details')
@section('page-description', 'Complete order information')

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.orders.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Order {{ $order->order_number }}</h5>
            </div>

            <div class="card-body">

                <div class="row g-3">
                    <div class="col-md-4">
                        <small class="text-muted">Order Status</small>
                        <h6>{{ ucfirst(str_replace('_', ' ', $order->status)) }}</h6>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Delivery Status</small>
                        <h6>{{ ucfirst(str_replace('_', ' ', $order->delivery_status ?? 'Not Assigned')) }}</h6>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Order Type</small>
                        <h6>{{ ucfirst($order->order_type) }}</h6>
                    </div>
                </div>

                <hr>

                <h6>Ordered Items</h6>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>{{ $item->item_name }}</td>
                                    <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>₹{{ number_format($item->total_price, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        No items found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <hr>

                <div class="text-end">
                    <p>Subtotal: ₹{{ number_format($order->subtotal, 2) }}</p>
                    <p>Delivery Fee: ₹{{ number_format($order->delivery_fee, 2) }}</p>
                    <p>Discount: ₹{{ number_format($order->discount, 2) }}</p>
                    <h5>
                        Total: ₹{{ number_format($order->total_amount, 2) }}
                    </h5>
                </div>

            </div>
        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Customer Information</h5>
            </div>

            <div class="card-body">
                <p>
                    <strong>Name:</strong>
                    {{ $order->customer->name ?? 'N/A' }}
                </p>

                <p>
                    <strong>Customer ID:</strong>
                    {{ $order->customer_id ?? 'Guest' }}
                </p>

                <p class="mb-0">
                    <strong>Address:</strong>
                    {{ $order->delivery_address ?? 'Pickup Order' }}
                </p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Branch Information</h5>
            </div>

            <div class="card-body">
                <p>
                    <strong>Branch:</strong>
                    {{ $order->branch->branch_name ?? 'N/A' }}
                </p>
                <p class="mb-0">
                    <strong>Branch Phone:</strong>
                    {{ $order->branch->phone ?? 'N/A' }}
                </p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Payment Information</h5>
            </div>

            <div class="card-body">
                <p>
                    <strong>Method:</strong>
                    {{ ucfirst($order->payment_method) }}
                </p>

                <p>
                    <strong>Status:</strong>
                    {{ ucfirst($order->payment_status) }}
                </p>

                <p class="mb-0">
                    <strong>Total:</strong>
                    ₹{{ number_format($order->total_amount, 2) }}
                </p>
            </div>
        </div>

    </div>

</div>

@endsection