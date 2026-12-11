
@extends('layouts.customer')

@section('title', 'My Orders')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">My Orders</h2>
            <p class="text-muted mb-0">Track and manage your food orders.</p>
        </div>

        <a href="{{ route('customer.menu') }}" class="btn btn-warning fw-bold">
            <i class="bi bi-plus-lg"></i> Order More
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($orders->count())

        <div class="row g-3">

            @foreach($orders as $order)

                <div class="col-12">

                    <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4">

                        <div class="row align-items-center g-3">

                            <div class="col-md-3">
                                <small class="text-muted">ORDER NUMBER</small>
                                <h6 class="fw-bold mb-1">
                                    {{ $order->order_number }}
                                </h6>
                                <small class="text-muted">
                                    {{ $order->created_at->format('d M Y, h:i A') }}
                                </small>
                            </div>

                            <div class="col-md-3">
                                <small class="text-muted">RESTAURANT</small>
                                <h6 class="fw-bold mb-0">
                                    {{ $order->branch->branch_name ?? 'Restaurant' }}
                                </h6>
                                <small class="text-muted">
                                    {{ ucfirst($order->order_type) }}
                                </small>
                            </div>

                            <div class="col-md-2">
                                <small class="text-muted">TOTAL AMOUNT</small>
                                <h5 class="fw-bold text-warning mb-0">
                                    ₹{{ number_format($order->total_amount, 2) }}
                                </h5>
                            </div>

                            <div class="col-md-2">
                                <small class="text-muted">ORDER STATUS</small>
                                <div>
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'accepted' => 'info',
                                            'preparing' => 'primary',
                                            'ready_for_pickup' => 'info',
                                            'delivered' => 'success',
                                            'cancelled' => 'danger',
                                            'rejected' => 'danger',
                                        ];

                                        $color = $statusColors[$order->status] ?? 'secondary';
                                    @endphp

                                    <span class="badge bg-{{ $color }}">
                                        {{ ucwords(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-2 text-md-end">
                                <a href="{{ route('customer.orders.show', $order->id) }}"
                                   class="btn btn-outline-warning">
                                    View Details
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>

    @else

        <div class="text-center bg-white rounded-4 shadow-sm p-5">
            <div style="font-size:70px;">🍽️</div>
            <h4 class="fw-bold mt-3">No Orders Yet!</h4>
            <p class="text-muted">
                You haven't placed any orders. Explore our delicious menu.
            </p>

            <a href="{{ route('customer.menu') }}" class="btn btn-warning fw-bold">
                Explore Menu
            </a>
        </div>

    @endif

</div>

@endsection
