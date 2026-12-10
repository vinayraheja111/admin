@extends('layouts.delivery')

@section('title', 'Delivery History')
@section('page-heading', 'Delivery History')
@section('page-description', 'View all your completed deliveries')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Completed Orders</h5>
    </div>

    <div class="card-body">

        @forelse($history as $order)

            <div class="border rounded-3 p-3 mb-3">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <div>
                        <h6 class="mb-1">
                            {{ $order->order_number }}
                        </h6>

                        <small class="text-muted">
                            {{ $order->branch->branch_name ?? 'N/A' }}
                        </small>
                    </div>

                    <span class="badge bg-success align-self-start">
                        Delivered
                    </span>

                </div>

                <hr>

                <div class="row">

                    <div class="col-md-4 mb-2">
                        <small class="text-muted">Order Type</small>
                        <div>{{ ucfirst($order->order_type) }}</div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <small class="text-muted">Completed On</small>
                        <div>
                            {{ $order->delivered_at
                                ? $order->delivered_at->format('d M Y, h:i A')
                                : 'N/A' }}
                        </div>
                    </div>

                    <div class="col-md-4 mb-2">
                        <small class="text-muted">Order Amount</small>
                        <div class="fw-bold">
                            ₹{{ number_format($order->total_amount, 2) }}
                        </div>
                    </div>

                </div>

                @if($order->delivery_address)
                    <div class="mt-2">
                        <small class="text-muted">Delivery Address</small>
                        <div>{{ $order->delivery_address }}</div>
                    </div>
                @endif

            </div>

        @empty

            <div class="text-center py-5">
                <i class="bi bi-clock-history fs-1 text-muted"></i>
                <h5 class="mt-3">No Delivery History</h5>
                <p class="text-muted">
                    Your completed deliveries will appear here.
                </p>
            </div>

        @endforelse

        <div class="mt-3">
            {{ $history->links() }}
        </div>

    </div>
</div>

@endsection