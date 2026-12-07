
@extends('layouts.owner')

@section('title', 'Payments')
@section('page-heading', 'Payments Management')
@section('page-description', 'Track your branch payments and earnings')

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

{{-- Summary Cards --}}
<div class="row g-3 mb-4">

    @php
        $cards = [
            ['title' => 'Total Paid', 'amount' => $totalPaid, 'icon' => 'bi-wallet2', 'color' => 'success'],
            ['title' => 'Net Revenue', 'amount' => $netRevenue, 'icon' => 'bi-cash-stack', 'color' => 'primary'],
            ['title' => 'Cash Collection', 'amount' => $cashPayments, 'icon' => 'bi-cash', 'color' => 'warning'],
            ['title' => 'Online Collection', 'amount' => $onlinePayments, 'icon' => 'bi-credit-card', 'color' => 'info'],
            ['title' => 'Pending Payments', 'amount' => $pendingPayments, 'icon' => 'bi-hourglass-split', 'color' => 'secondary'],
            ['title' => 'Refunded Amount', 'amount' => $totalRefunded, 'icon' => 'bi-arrow-counterclockwise', 'color' => 'danger'],
        ];
    @endphp

    @foreach($cards as $card)
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">{{ $card['title'] }}</p>
                        <h4 class="fw-bold mb-0">
                            ₹{{ number_format($card['amount'], 2) }}
                        </h4>
                    </div>

                    <div class="bg-{{ $card['color'] }} bg-opacity-10 p-3 rounded-3">
                        <i class="bi {{ $card['icon'] }} text-{{ $card['color'] }} fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">Filter Transactions</h5>

        <form action="{{ route('owner.payments.index') }}" method="GET">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Branch</label>
                    <select name="branch_id" class="form-select">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Payment Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach(['pending', 'paid', 'failed', 'refunded'] as $status)
                            <option value="{{ $status }}"
                                {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Payment Method</label>
                    <select name="method" class="form-select">
                        <option value="">All Methods</option>
                        <option value="cash" {{ request('method') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="online" {{ request('method') == 'online' ? 'selected' : '' }}>Online</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control"
                        value="{{ request('from_date') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control"
                        value="{{ request('to_date') }}">
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button class="btn btn-warning px-4">Apply Filters</button>
                    <a href="{{ route('owner.payments.index') }}"
                       class="btn btn-outline-secondary">Reset</a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- Transactions Table --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-4">Transaction History</h5>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Transaction ID</th>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Branch</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>
                                {{ $payment->transaction_id ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $payment->order->order_number ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $payment->order->customer->name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $payment->branch->branch_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ ucfirst($payment->payment_method) }}
                            </td>

                            <td>
                                <strong>₹{{ number_format($payment->amount, 2) }}</strong>
                            </td>

                            <td>
                                @php
                                    $colors = [
                                        'pending' => 'warning',
                                        'paid' => 'success',
                                        'failed' => 'danger',
                                        'refunded' => 'secondary',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $colors[$payment->payment_status] ?? 'secondary' }}">
                                    {{ ucfirst($payment->payment_status) }}
                                </span>
                            </td>

                            <td>
                                {{ $payment->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <a href="{{ route('owner.payments.show', $payment->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="bi bi-wallet2 fs-1 d-block mb-2"></i>
                                No transactions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $payments->links() }}
        </div>

    </div>
</div>

@endsection
