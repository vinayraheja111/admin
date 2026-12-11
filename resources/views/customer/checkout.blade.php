
@extends('layouts.customer')

@section('title', 'Checkout')

@section('content')

<div class="container py-5">

    <h2 class="fw-bold mb-4">Complete Your Order</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('customer.checkout.place') }}" method="POST">
        @csrf

        <div class="row g-4">

            <div class="col-lg-7">

                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

                    <h5 class="fw-bold mb-3">Order Type</h5>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio"
                               name="order_type" value="delivery"
                               id="delivery" checked>
                        <label class="form-check-label" for="delivery">
                            Home Delivery
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio"
                               name="order_type" value="pickup"
                               id="pickup">
                        <label class="form-check-label" for="pickup">
                            Self Pickup
                        </label>
                    </div>

                    <div class="mt-4" id="addressBox">
                        <label class="form-label fw-semibold">
                            Delivery Address
                        </label>

                        <textarea name="delivery_address"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter your complete address">{{ old('delivery_address') }}</textarea>

                        @error('delivery_address')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">

                    <h5 class="fw-bold mb-3">Payment Method</h5>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio"
                               name="payment_method" value="cash"
                               id="cash" checked>
                        <label class="form-check-label" for="cash">
                            Cash on Delivery / Pickup
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio"
                               name="payment_method" value="online"
                               id="online">
                        <label class="form-check-label" for="online">
                            Online Payment
                        </label>
                    </div>

                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
                    <label class="form-label fw-semibold">
                        Special Instructions (Optional)
                    </label>

                    <textarea name="customer_note" class="form-control"
                              rows="2"
                              placeholder="Any special request?">{{ old('customer_note') }}</textarea>
                </div>

            </div>

            <div class="col-lg-5">

                <div class="card border-0 shadow-sm rounded-4 p-4">

                    <h5 class="fw-bold mb-3">Order Summary</h5>

                    <p class="text-muted small mb-1">Restaurant</p>
                    <h6 class="fw-bold mb-4">{{ $branch->branch_name }}</h6>

                    @foreach($items as $item)
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <strong>{{ $item['name'] }}</strong>
                                <div class="text-muted small">
                                    Qty: {{ $item['quantity'] }}
                                </div>
                            </div>

                            <strong>
                                ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                            </strong>
                        </div>
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <strong>₹{{ number_format($subtotal, 2) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Delivery Fee</span>
                        <strong>₹0.00</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fw-bold">Total</h5>
                        <h5 class="fw-bold text-warning">
                            ₹{{ number_format($subtotal, 2) }}
                        </h5>
                    </div>

                    <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold">
                        Place Order <i class="bi bi-arrow-right"></i>
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
    const delivery = document.getElementById('delivery');
    const pickup = document.getElementById('pickup');
    const addressBox = document.getElementById('addressBox');

    function toggleAddress() {
        addressBox.style.display = delivery.checked ? 'block' : 'none';
    }

    delivery.addEventListener('change', toggleAddress);
    pickup.addEventListener('change', toggleAddress);

    toggleAddress();
</script>

@endsection
