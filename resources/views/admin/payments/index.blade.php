@extends('layouts.admin')

@section('title', 'Payments')
@section('page-heading', 'Payments Management')
@section('page-description', 'Monitor payments across all branches')

@section('content')

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Total Transactions</small>
            <h3 class="fw-bold mt-2">{{ $totalPayments }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Successful Amount</small>
            <h3 class="fw-bold text-success mt-2">
                ₹{{ number_format($successfulAmount, 2) }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Pending Amount</small>
            <h3 class="fw-bold text-warning mt-2">
                ₹{{ number_format($pendingAmount, 2) }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Failed Transactions</small>
            <h3 class="fw-bold text-danger mt-2">{{ $failedPayments }}</h3>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">

        <form method="GET" action="{{ route('admin.payments.index') }}">

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Order number or transaction ID">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Branch</label>
                    <select name="branch_id" class="form-select">
                        <option value="">All Branches</option>

                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                @selected(request('branch_id') == $branch->id)>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Payment Status</label>
                    <select name="payment_status" class="form-select">
                        <option value="">All Status</option>

                        @foreach(['pending', 'paid', 'failed', 'refunded'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('payment_status') == $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.payments.index') }}"
                       class="btn btn-outline-secondary">Reset</a>
                </div>

            </div>

        </form>

    </div>
</div>

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Payment History</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Branch</th>
                        <th>Payment Method</th>
                        <th>Amount</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($payments as $payment)

                        <tr>
                            <td>
                                {{ $payment->order->order_number ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $payment->branch->branch_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ ucfirst($payment->payment_method) }}
                            </td>

                            <td class="fw-semibold">
                                ₹{{ number_format($payment->amount, 2) }}
                            </td>

                            <td>
                                {{ $payment->transaction_id ?? 'N/A' }}
                            </td>

                            <td>
                                @php
                                    $statusColor = match($payment->payment_status) {
                                        'paid' => 'success',
                                        'pending' => 'warning',
                                        'failed' => 'danger',
                                        'refunded' => 'info',
                                        default => 'secondary'
                                    };
                                @endphp

                                <span class="badge bg-{{ $statusColor }}">
                                    {{ ucfirst($payment->payment_status) }}
                                </span>
                            </td>

                            <td>
                                {{ $payment->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <a href="{{ route('admin.payments.show', $payment->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-4">
                                No payment records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{ $payments->links() }}

    </div>
</div>

@endsection