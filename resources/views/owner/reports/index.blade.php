
@extends('layouts.owner')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Business Reports</h3>
            <p class="text-muted mb-0">Track your restaurant business performance.</p>
        </div>

        <button onclick="window.print()" class="btn btn-outline-primary">
            <i class="bi bi-printer me-2"></i> Print Report
        </button>
    </div>

    {{-- DATE FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('owner.reports.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">From Date</label>
                        <input type="date" name="from_date"
                               class="form-control"
                               value="{{ $fromDate }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">To Date</label>
                        <input type="date" name="to_date"
                               class="form-control"
                               value="{{ $toDate }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Select Branch</label>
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

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-funnel me-1"></i> Apply
                        </button>

                        <a href="{{ route('owner.reports.index') }}"
                           class="btn btn-light border">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- ORDER & SALES CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Orders</p>
                            <h3 class="fw-bold">{{ $totalOrders }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                            <i class="bi bi-bag fs-3"></i>
                        </div>
                    </div>
                    <small class="text-muted">Orders received</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Delivered Orders</p>
                            <h3 class="fw-bold text-success">{{ $deliveredOrders }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                            <i class="bi bi-check-circle fs-3"></i>
                        </div>
                    </div>
                    <small class="text-muted">Successfully completed</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Cancelled / Rejected</p>
                            <h3 class="fw-bold text-danger">{{ $cancelledOrders }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                            <i class="bi bi-x-circle fs-3"></i>
                        </div>
                    </div>
                    <small class="text-muted">Unsuccessful orders</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Sales</p>
                            <h3 class="fw-bold text-primary">
                                ₹{{ number_format($totalSales, 2) }}
                            </h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                            <i class="bi bi-currency-rupee fs-3"></i>
                        </div>
                    </div>
                    <small class="text-muted">Delivered orders only</small>
                </div>
            </div>
        </div>

    </div>

    {{-- AVERAGE ORDER VALUE --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Average Order Value</p>
                    <h3 class="fw-bold mb-0">
                        ₹{{ number_format($averageOrderValue, 2) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Branches</p>
                    <h3 class="fw-bold mb-0">{{ $branches->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- BRANCH WISE SALES --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Branch Wise Sales</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Branch Name</th>
                        <th>Total Orders</th>
                        <th>Total Sales</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($branchSales as $index => $branch)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $branch->branch_name }}</td>
                            <td>{{ $branch->total_orders }}</td>
                            <td class="fw-bold text-success">
                                ₹{{ number_format($branch->total_sales, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No branch sales found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- POPULAR FOOD ITEMS --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Top Selling Food Items</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Food Item</th>
                        <th>Quantity Sold</th>
                        <th>Total Sales</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($popularItems as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $item->item_name }}</td>
                            <td>{{ $item->total_quantity }}</td>
                            <td class="fw-bold text-success">
                                ₹{{ number_format($item->total_sales, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No food item sales found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAYMENT REPORT --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Payment Collection Report</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-3">
                    <div class="p-3 bg-success bg-opacity-10 rounded-3">
                        <p class="text-muted mb-1">Cash Collection</p>
                        <h4 class="fw-bold text-success mb-0">
                            ₹{{ number_format($cashCollection, 2) }}
                        </h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 bg-primary bg-opacity-10 rounded-3">
                        <p class="text-muted mb-1">Online Collection</p>
                        <h4 class="fw-bold text-primary mb-0">
                            ₹{{ number_format($onlineCollection, 2) }}
                        </h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 bg-warning bg-opacity-10 rounded-3">
                        <p class="text-muted mb-1">Pending Payments</p>
                        <h4 class="fw-bold text-warning mb-0">
                            ₹{{ number_format($pendingPayments, 2) }}
                        </h4>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 bg-danger bg-opacity-10 rounded-3">
                        <p class="text-muted mb-1">Refunded Amount</p>
                        <h4 class="fw-bold text-danger mb-0">
                            ₹{{ number_format($refundedAmount, 2) }}
                        </h4>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<style>
@media print {
    .sidebar, .navbar, button, form, .btn {
        display: none !important;
    }

    body {
        background: white !important;
    }

    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        break-inside: avoid;
    }
}
</style>

@endsection
