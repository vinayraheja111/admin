
@extends('layouts.admin')

@section('title', 'Reports & Analytics')
@section('page-heading', 'Reports & Analytics')
@section('page-description', 'Monitor orders, revenue and branch performance')

@section('content')

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports.index') }}">
            <div class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date"
                           value="{{ request('from_date') }}"
                           class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date"
                           value="{{ request('to_date') }}"
                           class="form-control">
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
                    <label class="form-label">Order Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach(['pending', 'accepted', 'preparing', 'ready_for_pickup', 'delivered', 'rejected', 'cancelled'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') == $status)>
                                {{ ucwords(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" type="submit">
                        Apply Filters
                    </button>
                    <a href="{{ route('admin.reports.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Orders</div>
                <h3 class="fw-bold mb-0">{{ number_format($totalOrders) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Completed Orders</div>
                <h3 class="fw-bold text-success mb-0">
                    {{ number_format($completedOrders) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Cancelled / Rejected</div>
                <h3 class="fw-bold text-danger mb-0">
                    {{ number_format($cancelledOrders) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Paid Revenue</div>
                <h3 class="fw-bold text-primary mb-0">
                    ₹{{ number_format($totalRevenue, 2) }}
                </h3>
            </div>
        </div>
    </div>

</div>

{{-- Daily Sales --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Daily Sales Report</h5>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Total Orders</th>
                    <th>Revenue</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dailySales as $sale)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($sale['date'])->format('d M Y') }}</td>
                        <td>{{ $sale['total_orders'] }}</td>
                        <td>₹{{ number_format($sale['revenue'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No sales data found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Branch Wise Sales --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Branch-wise Sales</h5>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Total Orders</th>
                    <th>Revenue</th>
                </tr>
            </thead>
            <tbody>
                @forelse($branchSales as $sale)
                    <tr>
                        <td>{{ $sale['branch_name'] }}</td>
                        <td>{{ $sale['total_orders'] }}</td>
                        <td>₹{{ number_format($sale['revenue'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No branch data found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Payment Report --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Payment Method Report</h5>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Payment Method</th>
                    <th>Total Orders</th>
                    <th>Paid Revenue</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paymentReport as $payment)
                    <tr>
                        <td>{{ ucfirst($payment['payment_method'] ?? 'N/A') }}</td>
                        <td>{{ $payment['total_orders'] }}</td>
                        <td>₹{{ number_format($payment['revenue'] ?? '0.00', 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No payment data found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Top Selling Items --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Top Selling Food Items</h5>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Food Item</th>
                    <th>Quantity Sold</th>
                    <th>Total Sales</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topItems as $item)
                    <tr>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->total_quantity }}</td>
                        <td>₹{{ number_format($item->total_sales, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No item sales found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
