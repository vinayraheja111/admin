
@extends('layouts.customer')

@section('title', 'My Cart')

@section('content')

<style>
    .cart-heading {
        font-weight: 800;
        color: #1e293b;
    }

    .cart-card, .summary-card {
        border: 0;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(0,0,0,.06);
    }

    .cart-item {
        padding: 20px;
        border-bottom: 1px solid #f1f5f9;
    }

    .cart-item:last-child {
        border-bottom: 0;
    }

    .food-image {
        width: 95px;
        height: 95px;
        object-fit: cover;
        border-radius: 12px;
        background: #f1f5f9;
    }

    .qty-control {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #e2e8f0;
        padding: 5px 10px;
        border-radius: 9px;
    }

    .qty-control button {
        border: 0;
        background: transparent;
        font-size: 18px;
        font-weight: bold;
    }

    .checkout-btn {
        background: #ea580c;
        border: none;
        color: white;
        padding: 13px;
        border-radius: 10px;
        font-weight: 700;
        width: 100%;
    }

    .checkout-btn:hover {
        background: #c2410c;
        color: white;
    }
</style>

<div class="container py-4">

    <div class="mb-4">
        <h2 class="cart-heading">Your Shopping Cart 🛒</h2>
        <p class="text-muted">Review your delicious food before checkout.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(count($cart) > 0)

        <div class="row g-4">

            {{-- Cart Items --}}
            <div class="col-lg-8">
                <div class="card cart-card">
                    @foreach($cart as $id => $item)

                        @if($id !== '_branch_id')
                            <div class="cart-item">
                                <div class="row align-items-center g-3">

                                    <div class="col-auto">
                                        @if(!empty($item['image']))
                                            <img src="{{ asset('storage/'.$item['image']) }}"
                                                 class="food-image" alt="Food">
                                        @else
                                            <div class="food-image d-flex align-items-center justify-content-center">
                                                <i class="bi bi-egg-fried fs-1 text-secondary"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col">
                                        <h6 class="fw-bold mb-1">
                                            {{ $item['name'] }}
                                        </h6>

                                        <div class="text-muted small">
                                            ₹{{ number_format($item['price'], 2) }} each
                                        </div>

                                        <div class="fw-bold text-danger mt-2">
                                            ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                                        </div>
                                    </div>

                                    <div class="col-md-auto">
                                        <form action="{{ route('customer.cart.update') }}"
                                              method="POST"
                                              class="qty-control">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                   name="menu_item_id"
                                                   value="{{ $id }}">

                                            <button type="submit"
                                                    name="quantity"
                                                    value="{{ max(1, $item['quantity'] - 1) }}"
                                                    {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                                −
                                            </button>

                                            <span class="fw-bold">
                                                {{ $item['quantity'] }}
                                            </span>

                                            <button type="submit"
                                                    name="quantity"
                                                    value="{{ $item['quantity'] + 1 }}">
                                                +
                                            </button>
                                        </form>
                                    </div>

                                    <div class="col-auto">
                                        <form action="{{ route('customer.cart.remove', $id) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Remove this item?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        @endif

                    @endforeach
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="col-lg-4">
                <div class="card summary-card">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">Order Summary</h5>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total Items</span>
                            <strong>{{ $totalItems }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal</span>
                            <strong>₹{{ number_format($subtotal, 2) }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Delivery Fee</span>
                            <span class="text-muted">Calculated at checkout</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="fw-bold">Total</h5>
                            <h5 class="fw-bold text-danger">
                                ₹{{ number_format($subtotal, 2) }}
                            </h5>
                        </div>

                        <a href="{{ route('customer.checkout') }}"
                           class="checkout-btn d-block text-center text-decoration-none">
                            Proceed to Checkout
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                        <a href="{{ route('customer.menu') }}"
                           class="btn btn-outline-secondary w-100 mt-3">
                            Continue Shopping
                        </a>

                    </div>
                </div>
            </div>

        </div>

    @else

        <div class="card cart-card text-center py-5">
            <div class="card-body">
                <i class="bi bi-cart-x display-1 text-muted"></i>
                <h4 class="fw-bold mt-3">Your cart is empty!</h4>
                <p class="text-muted">
                    Looks like you haven't added anything delicious yet.
                </p>

                <a href="{{ route('customer.menu') }}"
                   class="btn btn-danger px-4">
                    Explore Menu
                </a>
            </div>
        </div>

    @endif

</div>

@endsection
