
@extends('layouts.owner')

@section('title', 'Order Details')
@section('page-heading', 'Order Details')
@section('page-description', 'View order information and manage order status')

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">{{ $order->order_number }}</h5>
        <small class="text-muted">
            Placed on {{ $order->created_at->format('d M Y, h:i A') }}
        </small>
    </div>

    <a href="{{ route('owner.orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="row g-4">

    {{-- Left Side --}}
    <div class="col-lg-8">

        {{-- Order Items --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Ordered Items</h5>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->item_name }}</strong>
                                        @if($item->item_note)
                                            <br>
                                            <small class="text-muted">{{ $item->item_note }}</small>
                                        @endif
                                    </td>
                                    <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>
                                        <strong>₹{{ number_format($item->total_price, 2) }}</strong>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="ms-auto" style="max-width: 300px;">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery Fee</span>
                        <span>₹{{ number_format($order->delivery_fee, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Discount</span>
                        <span>- ₹{{ number_format($order->discount, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax</span>
                        <span>₹{{ number_format($order->tax, 2) }}</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span>₹{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Customer Details --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Customer Details</h5>

                <p class="mb-2">
                    <strong>Name:</strong>
                    {{ $order->customer->name ?? 'N/A' }}
                </p>

                <p class="mb-2">
                    <strong>Email:</strong>
                    {{ $order->customer->email ?? 'N/A' }}
                </p>

                <p class="mb-2">
                    <strong>Order Type:</strong>
                    {{ ucfirst($order->order_type) }}
                </p>

                @if($order->order_type === 'delivery')
                    <p class="mb-2">
                        <strong>Delivery Address:</strong>
                        {{ $order->delivery_address ?? 'Not available' }}
                    </p>
                @endif

                @if($order->customer_note)
                    <p class="mb-0">
                        <strong>Customer Note:</strong>
                        {{ $order->customer_note }}
                    </p>
                @endif
            </div>
        </div>

    </div>

    {{-- Right Side --}}
    <div class="col-lg-4">

        {{-- Order Status --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Order Status</h5>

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

                <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }} fs-6 mb-3">
                    {{ ucwords(str_replace('_', ' ', $order->status)) }}
                </span>

                @if($order->status === 'pending')

                    <form action="{{ route('owner.orders.accept', $order->id) }}" method="POST" class="mb-3">
                        @csrf
                        <button class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> Accept Order
                        </button>
                    </form>

                    <form action="{{ route('owner.orders.reject', $order->id) }}" method="POST">
                        @csrf

                        <div class="mb-2">
                            <label class="form-label">Rejection Reason</label>
                            <textarea name="rejection_reason" class="form-control"
                                rows="3" required></textarea>
                        </div>

                        <button class="btn btn-danger w-100"
                            onclick="return confirm('Are you sure you want to reject this order?')">
                            Reject Order
                        </button>
                    </form>

                @elseif(in_array($order->status, ['accepted', 'preparing']))

                    @php
                        $nextStatus = $order->status === 'accepted'
                            ? 'preparing'
                            : 'ready_for_pickup';
                    @endphp

                    <form action="{{ route('owner.orders.status', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="status" value="{{ $nextStatus }}">

                        <button class="btn btn-warning w-100">
                            @if($nextStatus === 'preparing')
                                Start Preparing
                            @else
                                Mark Ready for Pickup
                            @endif
                        </button>
                    </form>

                @elseif($order->status === 'ready_for_pickup')
                    <p class="text-muted mb-0">
                        Order is ready. Waiting for delivery partner pickup.
                    </p>
                @else
                    <p class="text-muted mb-0">
                        No further owner action is available for this order.
                    </p>
                @endif

                @if($order->rejection_reason)
                    <hr>
                    <strong>Rejection Reason:</strong>
                    <p class="text-danger mb-0">{{ $order->rejection_reason }}</p>
                @endif
            </div>
        </div>

        {{-- Branch and Payment Details --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Other Details</h5>

                <p>
                    <strong>Branch:</strong><br>
                    {{ $order->branch->branch_name ?? 'N/A' }}
                </p>

                <p>
                    <strong>Payment Method:</strong><br>
                    {{ ucfirst($order->payment_method) }}
                </p>

                <p class="mb-0">
                    <strong>Payment Status:</strong><br>
                    {{ ucfirst($order->payment_status) }}
                </p>
            </div>
        </div>

    </div>

</div>

@endsection
