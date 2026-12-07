
@extends('layouts.owner')

@section('title', 'Payment Details')
@section('page-heading', 'Payment Details')
@section('page-description', 'View complete payment and transaction information')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">Transaction #{{ $payment->id }}</h5>
        <span class="text-muted">Order: {{ $payment->order->order_number ?? 'N/A' }}</span>
    </div>

    <a href="{{ route('owner.payments.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Payments
    </a>
</div>

<div class="row g-4">

    {{-- Payment Information --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4">Payment Information</h6>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Payment ID</span>
                    <strong>#{{ $payment->id }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Amount</span>
                    <strong class="text-success fs-5">
                        ₹{{ number_format($payment->amount, 2) }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Payment Method</span>
                    <strong>{{ ucfirst($payment->payment_method) }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Payment Status</span>
                    <span class="badge bg-{{ $payment->payment_status === 'paid' ? 'success' : ($payment->payment_status === 'failed' ? 'danger' : ($payment->payment_status === 'refunded' ? 'info' : 'warning')) }}">
                        {{ ucfirst($payment->payment_status) }}
                    </span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Transaction ID</span>
                    <strong>{{ $payment->transaction_id ?? 'N/A' }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Payment Gateway</span>
                    <strong>{{ $payment->payment_gateway ?? 'N/A' }}</strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Payment Date</span>
                    <strong>{{ $payment->created_at->format('d M Y, h:i A') }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Refund Information --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4">Refund Information</h6>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Refund Amount</span>
                    <strong class="text-danger">
                        ₹{{ number_format($payment->refund_amount, 2) }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Refund Reference</span>
                    <strong>{{ $payment->refund_reference ?? 'N/A' }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Refund Date</span>
                    <strong>
                        {{ $payment->refunded_at ? $payment->refunded_at->format('d M Y, h:i A') : 'N/A' }}
                    </strong>
                </div>

                <hr>

                <div class="mb-2 text-muted">Notes</div>
                <p class="mb-0">
                    {{ $payment->notes ?? 'No notes available.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Order Information --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4">Associated Order</h6>

                @if($payment->order)
                    <div class="row g-3">
                        <div class="col-md-3">
                            <small class="text-muted">Order Number</small>
                            <div class="fw-semibold">{{ $payment->order->order_number }}</div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Customer</small>
                            <div class="fw-semibold">
                                {{ $payment->order->customer->name ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Order Type</small>
                            <div class="fw-semibold">
                                {{ ucfirst($payment->order->order_type) }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Order Status</small>
                            <div class="fw-semibold">
                                {{ ucfirst(str_replace('_', ' ', $payment->order->status)) }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Order Total</small>
                            <div class="fw-semibold">
                                ₹{{ number_format($payment->order->total_amount, 2) }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Branch</small>
                            <div class="fw-semibold">
                                {{ $payment->branch->branch_name ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-muted mb-0">Order information not available.</p>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection
