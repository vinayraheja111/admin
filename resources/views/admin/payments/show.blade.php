@extends('layouts.admin')

@section('title', 'Payment Details')
@section('page-heading', 'Payment Details')
@section('page-description', 'View complete transaction information')

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.payments.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Payments
    </a>
</div>

<div class="row g-4">

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Payment Information</h5>
            </div>

            <div class="card-body">

                <p><strong>Payment ID:</strong> {{ $payment->id }}</p>

                <p>
                    <strong>Order Number:</strong>
                    {{ $payment->order->order_number ?? 'N/A' }}
                </p>

                <p>
                    <strong>Method:</strong>
                    {{ ucfirst($payment->payment_method) }}
                </p>

                <p>
                    <strong>Status:</strong>
                    {{ ucfirst($payment->payment_status) }}
                </p>

                <p>
                    <strong>Amount:</strong>
                    ₹{{ number_format($payment->amount, 2) }}
                </p>

                <p>
                    <strong>Transaction ID:</strong>
                    {{ $payment->transaction_id ?? 'N/A' }}
                </p>

                <p>
                    <strong>Payment Gateway:</strong>
                    {{ $payment->payment_gateway ?? 'N/A' }}
                </p>

                <p class="mb-0">
                    <strong>Date:</strong>
                    {{ $payment->created_at->format('d M Y, h:i A') }}
                </p>

            </div>
        </div>
    </div>

    <div class="col-lg-6">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Branch Information</h5>
            </div>

            <div class="card-body">
                <p>
                    <strong>Branch:</strong>
                    {{ $payment->branch->branch_name ?? 'N/A' }}
                </p>

                <p class="mb-0">
                    <strong>Phone:</strong>
                    {{ $payment->branch->phone ?? 'N/A' }}
                </p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Refund Information</h5>
            </div>

            <div class="card-body">
                <p>
                    <strong>Refund Amount:</strong>
                    ₹{{ number_format($payment->refund_amount ?? 0, 2) }}
                </p>

                <p>
                    <strong>Refund Reference:</strong>
                    {{ $payment->refund_reference ?? 'N/A' }}
                </p>

                <p>
                    <strong>Refund Date:</strong>
                    {{ $payment->refunded_at
                        ? $payment->refunded_at->format('d M Y, h:i A')
                        : 'N/A' }}
                </p>

                <p class="mb-0">
                    <strong>Notes:</strong>
                    {{ $payment->notes ?? 'N/A' }}
                </p>
            </div>
        </div>

    </div>

</div>

@endsection