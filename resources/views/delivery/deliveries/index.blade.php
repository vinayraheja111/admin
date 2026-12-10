
@extends('layouts.delivery')

@section('title', 'My Deliveries')
@section('page-heading', 'My Deliveries')
@section('page-description', 'Manage your accepted and ongoing deliveries.')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Active Deliveries</h5>
                <p class="text-muted mb-0">
                    Your accepted and ongoing orders.
                </p>
            </div>

            <span class="badge bg-primary fs-6">
                {{ $deliveries->total() }} Orders
            </span>
        </div>

        @forelse($deliveries as $order)

            <div class="border rounded-4 p-3 mb-3">

                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div>
                        <h6 class="fw-bold mb-1">
                            {{ $order->order_number }}
                        </h6>

                        <small class="text-muted">
                            {{ $order->created_at->format('d M Y, h:i A') }}
                        </small>
                    </div>

                    <span class="badge
                        {{ $order->delivery_status === 'accepted' ? 'bg-primary' : 'bg-warning text-dark' }}">
                        {{ ucfirst(str_replace('_', ' ', $order->delivery_status)) }}
                    </span>
                </div>

                <hr>

                <div class="row g-3">

                    <div class="col-md-6">
                        <small class="text-muted">Restaurant Branch</small>
                        <div class="fw-semibold">
                            {{ $order->branch->branch_name ?? 'N/A' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Order Type</small>
                        <div class="fw-semibold">
                            {{ ucfirst($order->order_type) }}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <small class="text-muted">Delivery Address</small>
                        <div class="fw-semibold">
                            {{ $order->delivery_address ?? 'Pickup Order' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Order Amount</small>
                        <div class="fw-bold text-success">
                            ₹{{ number_format($order->total_amount, 2) }}
                        </div>
                    </div>

                </div>

                <div class="mt-3">

			    @if($order->delivery_status === 'accepted')

			        <form action="{{ route('delivery.deliveries.status', $order->id) }}"
			              method="POST">
			            @csrf
			            @method('PATCH')

			            <input type="hidden" name="delivery_status" value="picked_up">

			            <button type="submit" class="btn btn-primary">
			                <i class="bi bi-box-seam me-1"></i>
			                Mark as Picked Up
			            </button>
			        </form>

			    @elseif($order->delivery_status === 'picked_up')

			        <form action="{{ route('delivery.deliveries.status', $order->id) }}"
			              method="POST">
			            @csrf
			            @method('PATCH')

			            <input type="hidden" name="delivery_status" value="delivered">

			            <button type="submit" class="btn btn-success">
			                <i class="bi bi-check-circle me-1"></i>
			                Mark as Delivered
			            </button>
			        </form>

			    @endif

			</div>

            </div>

        @empty

            <div class="text-center py-5">
                <i class="bi bi-truck text-muted" style="font-size: 45px;"></i>

                <h5 class="fw-bold mt-3">No Active Deliveries</h5>

                <p class="text-muted">
                    Your accepted orders will appear here.
                </p>
            </div>

        @endforelse

        <div class="mt-3">
            {{ $deliveries->links() }}
        </div>

    </div>
</div>

@endsection
