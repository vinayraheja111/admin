
@extends('layouts.customer')

@section('title', 'My Dashboard')

@section('content')

<style>
    .customer-dashboard {
        background: #fffaf5;
        min-height: 100vh;
        padding: 28px 0 50px;
    }

    .customer-hero {
        background: linear-gradient(115deg, #7c2d12, #c2410c, #f97316);
        color: white;
        border-radius: 22px;
        padding: 35px;
        position: relative;
        overflow: hidden;
    }

    .customer-hero:after {
        content: "🍕";
        position: absolute;
        font-size: 150px;
        right: 45px;
        top: 5px;
        opacity: .18;
        transform: rotate(-18deg);
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-btn {
        background: white;
        color: #c2410c;
        border-radius: 10px;
        padding: 12px 22px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
    }

    .hero-btn:hover {
        background: #fff7ed;
        color: #9a3412;
    }

    .customer-stat {
        background: white;
        border: 1px solid #ffedd5;
        border-radius: 17px;
        padding: 21px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(124,45,18,.04);
    }

    .customer-stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 14px;
        font-size: 22px;
        margin-bottom: 16px;
    }

    .stat-orange { background: #ffedd5; color: #ea580c; }
    .stat-green { background: #dcfce7; color: #16a34a; }
    .stat-blue { background: #dbeafe; color: #2563eb; }
    .stat-purple { background: #f3e8ff; color: #9333ea; }

    .customer-panel {
        background: white;
        border: 1px solid #ffedd5;
        border-radius: 18px;
        box-shadow: 0 5px 18px rgba(124,45,18,.04);
        overflow: hidden;
    }

    .panel-heading {
        padding: 20px 22px;
        border-bottom: 1px solid #f1f5f9;
    }

    .panel-body {
        padding: 22px;
    }

    .active-order {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 14px;
        padding: 18px;
    }

    .quick-action {
        display: flex;
        align-items: center;
        gap: 14px;
        background: white;
        padding: 17px;
        border-radius: 14px;
        border: 1px solid #ffedd5;
        text-decoration: none;
        color: #292524;
        height: 100%;
        transition: .2s;
    }

    .quick-action:hover {
        transform: translateY(-3px);
        border-color: #fb923c;
        color: #c2410c;
        box-shadow: 0 7px 18px rgba(124,45,18,.07);
    }

    .quick-action-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: #fff7ed;
        color: #ea580c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .order-status {
        font-size: 12px;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 20px;
        display: inline-block;
        background: #f1f5f9;
        color: #475569;
    }

    .status-delivered { background: #dcfce7; color: #15803d; }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-accepted, .status-preparing { background: #dbeafe; color: #1d4ed8; }
    .status-rejected, .status-cancelled { background: #fee2e2; color: #b91c1c; }
    .status-ready_for_pickup { background: #f3e8ff; color: #7e22ce; }

    .food-empty {
        background: #fff7ed;
        border-radius: 14px;
        padding: 30px 15px;
    }

    @media(max-width: 767px) {
        .customer-hero { padding: 25px 20px; }
        .customer-hero:after { right: -20px; font-size: 110px; }
    }
</style>

<div class="customer-dashboard">
    <div class="container">

        {{-- Welcome Banner --}}
        <div class="customer-hero mb-4">
            <div class="hero-content">
                <div class="small mb-2" style="opacity:.85;">
                    {{ now()->format('l, d F Y') }}
                </div>

                <h2 class="fw-bold mb-2">
                    Welcome back, {{ auth()->user()->name }}! 👋
                </h2>

                <p class="mb-4" style="opacity:.9; max-width:500px;">
                    Good food, great mood! Your favourite meals are just a few clicks away.
                </p>

                <a href="{{ route('customer.menu') }}" class="hero-btn">
                    <i class="bi bi-bag-heart me-2"></i>
                    Order Delicious Food
                </a>
            </div>
        </div>

        {{-- Statistics --}}
        <div class="row g-3 mb-4">

            <div class="col-xl-3 col-md-6">
                <div class="customer-stat">
                    <div class="customer-stat-icon stat-orange">
                        <i class="bi bi-bag-check"></i>
                    </div>
                    <div class="text-muted small">Total Orders</div>
                    <h3 class="fw-bold mb-0">{{ $totalOrders }}</h3>
                    <small class="text-muted">Orders placed so far</small>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="customer-stat">
                    <div class="customer-stat-icon stat-blue">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="text-muted small">Active Orders</div>
                    <h3 class="fw-bold mb-0">{{ $activeOrders }}</h3>
                    <small class="text-muted">Currently in progress</small>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="customer-stat">
                    <div class="customer-stat-icon stat-green">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="text-muted small">Completed Orders</div>
                    <h3 class="fw-bold mb-0">{{ $completedOrders }}</h3>
                    <small class="text-muted">Successfully delivered</small>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="customer-stat">
                    <div class="customer-stat-icon stat-purple">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="text-muted small">Total Spent</div>
                    <h3 class="fw-bold mb-0">
                        ₹{{ number_format($totalSpent, 0) }}
                    </h3>
                    <small class="text-muted">On successfully paid orders</small>
                </div>
            </div>

        </div>

        {{-- Active Order --}}
        @if($activeOrder)
            @php
                $statusLabels = [
                    'pending' => 'Order Placed',
                    'accepted' => 'Order Accepted',
                    'preparing' => 'Preparing Your Food',
                    'ready_for_pickup' => 'Ready for Pickup',
                ];
            @endphp

            <div class="customer-panel mb-4">
                <div class="panel-heading d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">Your Active Order 🍽️</h5>
                        <small class="text-muted">Here's the latest update</small>
                    </div>
                    <span class="order-status status-{{ $activeOrder->status }}">
                        {{ $statusLabels[$activeOrder->status] ?? ucwords(str_replace('_', ' ', $activeOrder->status)) }}
                    </span>
                </div>

                <div class="panel-body">
                    <div class="active-order">
                        <div class="row align-items-center g-3">
                            <div class="col">
                                <div class="small text-muted">Order Number</div>
                                <h5 class="fw-bold mb-2">
                                    {{ $activeOrder->order_number }}
                                </h5>
                                <div class="text-muted small">
                                    <i class="bi bi-shop me-1"></i>
                                    {{ $activeOrder->branch->branch_name ?? 'Restaurant' }}
                                </div>
                            </div>

                            <div class="col-auto text-end">
                                <div class="small text-muted">Order Amount</div>
                                <h5 class="fw-bold text-danger mb-0">
                                    ₹{{ number_format($activeOrder->total_amount, 2) }}
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="row g-4 mb-4">

            {{-- Recent Orders --}}
            <div class="col-lg-8">
                <div class="customer-panel h-100">
                    <div class="panel-heading d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-1">Recent Orders</h5>
                            <small class="text-muted">Your latest food orders</small>
                        </div>
                        <span class="text-muted small">Last 5 orders</span>
                    </div>

                    <div class="panel-body p-0">
                        @forelse($recentOrders as $order)
                            <div class="p-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div>
                                        <div class="fw-bold">
                                            {{ $order->order_number }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $order->branch->branch_name ?? 'Restaurant' }}
                                            &bull;
                                            {{ $order->created_at->format('d M Y, h:i A') }}
                                        </small>
                                    </div>

                                    <div class="text-end">
                                        <div class="fw-bold mb-1">
                                            ₹{{ number_format($order->total_amount, 2) }}
                                        </div>
                                        <span class="order-status status-{{ $order->status }}">
                                            {{ ucwords(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="food-empty text-center m-3">
                                <div class="display-5 mb-2">🍔</div>
                                <h6 class="fw-bold">No orders yet!</h6>
                                <p class="text-muted small mb-3">
                                    Your delicious food journey starts here.
                                </p>
                                <a href="{{ route('customer.menu') }}"
                                   class="btn btn-danger btn-sm px-4">
                                    Explore Menu
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="col-lg-4">
                <div class="customer-panel h-100">
                    <div class="panel-heading">
                        <h5 class="fw-bold mb-1">Quick Actions</h5>
                        <small class="text-muted">What would you like to do?</small>
                    </div>

                    <div class="panel-body">
                        <div class="d-grid gap-3">

                            <a href="{{ route('customer.menu') }}" class="quick-action">
                                <div class="quick-action-icon">
                                    <i class="bi bi-egg-fried"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Explore Menu</div>
                                    <small class="text-muted">Find your favourite food</small>
                                </div>
                                <i class="bi bi-chevron-right ms-auto"></i>
                            </a>

                            <a href="{{ route('customer.cart') }}" class="quick-action">
                                <div class="quick-action-icon">
                                    <i class="bi bi-cart3"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">My Cart</div>
                                    <small class="text-muted">Review your cart items</small>
                                </div>
                                <i class="bi bi-chevron-right ms-auto"></i>
                            </a>

                            <a href="{{ route('customer.home') }}" class="quick-action">
                                <div class="quick-action-icon">
                                    <i class="bi bi-house"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Home Page</div>
                                    <small class="text-muted">Back to food homepage</small>
                                </div>
                                <i class="bi bi-chevron-right ms-auto"></i>
                            </a>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Food Promotion Banner --}}
        <div class="customer-panel">
            <div class="panel-body d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <div class="text-uppercase small fw-bold text-danger mb-2">
                        Freshly prepared for you
                    </div>
                    <h4 class="fw-bold mb-1">Hungry? Let's fix that! 😋</h4>
                    <p class="text-muted mb-0">
                        Discover tasty meals and order your favourites today.
                    </p>
                </div>

                <a href="{{ route('customer.menu') }}"
                   class="btn btn-danger px-4 py-2">
                    Browse Food <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

    </div>
</div>

@endsection
