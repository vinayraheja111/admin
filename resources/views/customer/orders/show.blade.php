
@extends('layouts.customer')

@section('title', 'Order Details')

@section('content')

<div class="container py-5">

    <a href="{{ route('customer.orders') }}"
       class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left"></i> Back to My Orders
    </a>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4 mb-4">

        <div>
            <h2 class="fw-bold mb-1">Order Details</h2>
            <p class="text-muted mb-0">
                Order #{{ $order->order_number }}
            </p>
        </div>

        <span class="badge bg-warning text-dark fs-6 p-2">
            {{ ucwords(str_replace('_', ' ', $order->status)) }}
        </span>

    </div>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

                <h5 class="fw-bold mb-3">Ordered Items</h5>

                @foreach($order->items as $item)

                    <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                        <div>
                            <h6 class="fw-bold mb-1">{{ $item->item_name }}</h6>
                            <small class="text-muted">
                                ₹{{ number_format($item->unit_price, 2) }}
                                × {{ $item->quantity }}
                            </small>
                        </div>

                        <strong>
                            ₹{{ number_format($item->total_price, 2) }}
                        </strong>

                    </div>

                @endforeach

                <div class="mt-4">

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <strong>₹{{ number_format($order->subtotal, 2) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery Fee</span>
                        <strong>₹{{ number_format($order->delivery_fee, 2) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Discount</span>
                        <strong>₹{{ number_format($order->discount, 2) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax</span>
                        <strong>₹{{ number_format($order->tax, 2) }}</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <h5 class="fw-bold">Total Amount</h5>
                        <h5 class="fw-bold text-warning">
                            ₹{{ number_format($order->total_amount, 2) }}
                        </h5>
                    </div>

                </div>

            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">

                <h5 class="fw-bold mb-3">Delivery Information</h5>

                <p class="mb-2">
                    <strong>Order Type:</strong>
                    {{ ucfirst($order->order_type) }}
                </p>

                @if($order->order_type === 'delivery')
                    <p class="mb-2">
                        <strong>Delivery Address:</strong><br>
                        {{ $order->delivery_address }}
                    </p>
                @endif

                @if($order->customer_note)
                    <p class="mb-0">
                        <strong>Your Instructions:</strong><br>
                        {{ $order->customer_note }}
                    </p>
                @endif

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

                <h5 class="fw-bold mb-3">Restaurant Details</h5>

                <h6 class="fw-bold">
                    {{ $order->branch->branch_name ?? 'Restaurant' }}
                </h6>

                <p class="text-muted mb-0">
                    {{ $order->branch->address ?? '' }}
                </p>

            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">

                <h5 class="fw-bold mb-3">Payment Information</h5>

                <p class="mb-2">
                    <strong>Method:</strong>
                    {{ ucfirst($order->payment_method) }}
                </p>

                <p class="mb-0">
                    <strong>Payment Status:</strong>

                    <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
