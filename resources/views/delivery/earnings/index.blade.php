@extends('layouts.delivery')

@section('title', 'My Earnings')
@section('page-heading', 'My Earnings')
@section('page-description', 'Track your delivery income')

@section('content')

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4">
            <small class="text-muted">Total Earnings</small>
            <h3 class="fw-bold text-success mt-2">
                ₹{{ number_format($totalEarnings, 2) }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4">
            <small class="text-muted">Today's Earnings</small>
            <h3 class="fw-bold mt-2">
                ₹{{ number_format($todayEarnings, 2) }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4">
            <small class="text-muted">Completed Deliveries</small>
            <h3 class="fw-bold mt-2">
                {{ $totalCompleted }}
            </h3>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Earning History</h5>
    </div>

    <div class="card-body">

        @forelse($recentEarnings as $order)

            <div class="border rounded-3 p-3 mb-3">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <div>
                        <h6 class="mb-1">{{ $order->order_number }}</h6>

                        <small class="text-muted">
                            {{ $order->branch->branch_name ?? 'N/A' }}
                        </small>
                    </div>

                    <h5 class="text-success">
                        + ₹{{ number_format($order->delivery_earning, 2) }}
                    </h5>

                </div>

                <small class="text-muted">
                    {{ $order->delivered_at
                        ? $order->delivered_at->format('d M Y, h:i A')
                        : 'N/A' }}
                </small>

            </div>

        @empty

            <div class="text-center py-5">
                <i class="bi bi-wallet2 fs-1 text-muted"></i>
                <h5 class="mt-3">No Earnings Yet</h5>
                <p class="text-muted">
                    Your delivery earnings will appear here.
                </p>
            </div>

        @endforelse

        {{ $recentEarnings->links() }}

    </div>

</div>

@endsection