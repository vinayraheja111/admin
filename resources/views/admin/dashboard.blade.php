
@extends('layouts.admin')

@section('title', 'Super Admin Dashboard')
@section('page-heading', 'Dashboard')
@section('page-description', 'Your complete restaurant business overview')

@section('content')

<style>
    .welcome-panel {
        background: linear-gradient(120deg, #172554, #1d4ed8, #2563eb);
        border-radius: 18px;
        color: white;
        padding: 30px;
        position: relative;
        overflow: hidden;
    }

    .welcome-panel:after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border: 35px solid rgba(255,255,255,.08);
        border-radius: 50%;
        right: 40px;
        top: -100px;
    }

    .stat-card {
        border: 0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15,23,42,.06);
        transition: .2s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(15,23,42,.10);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .soft-blue { background: #dbeafe; color: #2563eb; }
    .soft-green { background: #dcfce7; color: #16a34a; }
    .soft-orange { background: #ffedd5; color: #ea580c; }
    .soft-purple { background: #f3e8ff; color: #9333ea; }
    .soft-red { background: #fee2e2; color: #dc2626; }
    .soft-teal { background: #ccfbf1; color: #0f766e; }

    .dashboard-card {
        border: 0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15,23,42,.06);
    }

    .dashboard-card .card-header {
        background: white;
        border-bottom: 1px solid #f1f5f9;
        padding: 18px 20px;
        border-radius: 16px 16px 0 0;
    }

    .dashboard-card .card-body {
        padding: 20px;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        color: #1e293b;
        text-decoration: none;
        transition: .2s;
        height: 100%;
    }

    .quick-link:hover {
        border-color: #93c5fd;
        background: #eff6ff;
        color: #1d4ed8;
        transform: translateY(-2px);
    }

    .quick-link i {
        font-size: 22px;
    }

    .status-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 6px;
    }

    .progress {
        height: 8px;
        border-radius: 20px;
        background: #f1f5f9;
    }

    .table > :not(caption) > * > * {
        padding: 13px 10px;
    }
</style>

{{-- Welcome Banner --}}
<div class="welcome-panel mb-4">
    <div class="position-relative" style="z-index:1;">
        <div class="small opacity-75 mb-2">
            {{ now()->format('l, d F Y') }}
        </div>

        <h2 class="fw-bold mb-2">Welcome back, Super Admin! 👋</h2>

        <p class="mb-4 opacity-75">
            Here's what's happening with your food delivery business today.
        </p>

        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('admin.orders.index') }}"
               class="btn btn-light fw-semibold">
                <i class="bi bi-receipt me-1"></i> View All Orders
            </a>

            <a href="{{ route('admin.reports.index') }}"
               class="btn btn-outline-light fw-semibold">
                <i class="bi bi-bar-chart-line me-1"></i> View Reports
            </a>
        </div>
    </div>
</div>

{{-- Main Statistics --}}
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted small fw-semibold">Total Revenue</div>
                    <div class="stat-icon soft-green">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1">
                    ₹{{ number_format($totalRevenue, 0) }}
                </h3>
                <small class="text-muted">From paid orders</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted small fw-semibold">Total Orders</div>
                    <div class="stat-icon soft-blue">
                        <i class="bi bi-bag-check"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1">{{ number_format($totalOrders) }}</h3>
                <small class="text-muted">All time orders</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted small fw-semibold">Today's Orders</div>
                    <div class="stat-icon soft-orange">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1">{{ number_format($todayOrders) }}</h3>
                <small class="text-muted">Orders received today</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted small fw-semibold">Pending Orders</div>
                    <div class="stat-icon soft-red">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1">{{ number_format($pendingOrders) }}</h3>
                <small class="text-muted">Awaiting acceptance</small>
            </div>
        </div>
    </div>

</div>

{{-- Business Overview --}}
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold mb-2">Branches</div>
                        <h3 class="fw-bold mb-1">{{ $totalBranches }}</h3>
                        <small class="text-success">{{ $activeBranches }} active</small>
                    </div>
                    <div class="stat-icon soft-purple">
                        <i class="bi bi-shop"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold mb-2">Customers</div>
                        <h3 class="fw-bold mb-1">{{ $totalCustomers }}</h3>
                        <small class="text-muted">Registered customers</small>
                    </div>
                    <div class="stat-icon soft-blue">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold mb-2">Delivery Partners</div>
                        <h3 class="fw-bold mb-1">{{ $totalDeliveryPartners }}</h3>
                        <small class="text-muted">Registered partners</small>
                    </div>
                    <div class="stat-icon soft-teal">
                        <i class="bi bi-bicycle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold mb-2">This Month Revenue</div>
                        <h3 class="fw-bold mb-1">
                            ₹{{ number_format($monthlyRevenue, 0) }}
                        </h3>
                        <small class="text-muted">Paid orders this month</small>
                    </div>
                    <div class="stat-icon soft-orange">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Recent Orders and Branch Performance --}}
<div class="row g-3 mb-4">

    <div class="col-xl-8">
        <div class="card dashboard-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1">Recent Orders</h5>
                    <small class="text-muted">Latest customer orders</small>
                </div>
                <a href="{{ route('admin.orders.index') }}"
                   class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>

            <div class="card-body table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Branch</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td>
                                    <span class="fw-semibold">
                                        {{ $order->order_number }}
                                    </span>
                                    <div class="small text-muted">
                                        {{ $order->created_at->format('d M, h:i A') }}
                                    </div>
                                </td>
                                <td>{{ $order->customer->name ?? 'Guest' }}</td>
                                <td>{{ $order->branch->branch_name ?? 'N/A' }}</td>
                                <td class="fw-semibold">
                                    ₹{{ number_format($order->total_amount, 2) }}
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'accepted' => 'info',
                                            'preparing' => 'primary',
                                            'ready_for_pickup' => 'success',
                                            'delivered' => 'success',
                                            'rejected' => 'danger',
                                            'cancelled' => 'danger',
                                        ];
                                        $color = $statusColors[$order->status] ?? 'secondary';
                                    @endphp

                                    <span class="badge bg-{{ $color }}-subtle text-{{ $color }}">
                                        {{ ucwords(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No orders available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card dashboard-card h-100">
            <div class="card-header">
                <h5 class="fw-bold mb-1">Branch Performance</h5>
                <small class="text-muted">Top branches by paid revenue</small>
            </div>

            <div class="card-body">
                @forelse($branchPerformance as $branch)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">
                                {{ $branch->branch_name }}
                            </span>
                            <span class="fw-semibold">
                                ₹{{ number_format($branch->revenue, 0) }}
                            </span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar"
                                 role="progressbar"
                                 style="width: {{ $branchPerformance->max('revenue') > 0 ? ($branch->revenue / $branchPerformance->max('revenue')) * 100 : 0 }}%">
                            </div>
                        </div>
                        <small class="text-muted">
                            {{ $branch->total_orders }} orders
                        </small>
                    </div>
                @empty
                    <p class="text-muted text-center py-4 mb-0">
                        No branch sales available.
                    </p>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- Quick Actions --}}
<div class="card dashboard-card mb-4">
    <div class="card-header">
        <h5 class="fw-bold mb-1">Quick Actions</h5>
        <small class="text-muted">Manage your platform quickly</small>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.branches.index') }}" class="quick-link">
                    <i class="bi bi-shop text-primary"></i>
                    <div>
                        <div class="fw-semibold">Manage Branches</div>
                        <small class="text-muted">Add or update branches</small>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.owners.index') }}" class="quick-link">
                    <i class="bi bi-person-badge text-success"></i>
                    <div>
                        <div class="fw-semibold">Restaurant Owners</div>
                        <small class="text-muted">Manage owners</small>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.delivery-partners.index') }}" class="quick-link">
                    <i class="bi bi-bicycle text-warning"></i>
                    <div>
                        <div class="fw-semibold">Delivery Partners</div>
                        <small class="text-muted">Manage delivery team</small>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6">
                <a href="{{ route('admin.customers.index') }}" class="quick-link">
                    <i class="bi bi-people text-info"></i>
                    <div>
                        <div class="fw-semibold">Customers</div>
                        <small class="text-muted">View customers</small>
                    </div>
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
