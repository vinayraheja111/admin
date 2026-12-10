
@extends('layouts.customer')

@section('title', 'Our Menu')

@section('content')

<style>
    .menu-hero {
        background: linear-gradient(110deg, #29180f, #9b4b1c);
        color: white;
        border-radius: 22px;
        padding: 38px;
        margin-bottom: 35px;
    }

    .menu-hero h1 {
        font-size: 36px;
        font-weight: 800;
    }

    .category-link {
        display: inline-block;
        padding: 10px 20px;
        margin: 5px;
        border: 1px solid #f1dfd0;
        border-radius: 30px;
        text-decoration: none;
        color: #493326;
        background: white;
    }

    .category-link.active,
    .category-link:hover {
        background: #f5822a;
        color: white;
        border-color: #f5822a;
    }

    .menu-card {
        background: white;
        border: 1px solid #f0e8e1;
        border-radius: 17px;
        overflow: hidden;
        height: 100%;
        transition: .25s;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px #00000012;
    }

    .menu-image {
        height: 190px;
        background: #fff0e2;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .menu-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .menu-info {
        padding: 17px;
    }

    .menu-price {
        color: #e87520;
        font-size: 20px;
        font-weight: 800;
    }
</style>

<div class="container py-4">

    {{-- HERO --}}
    <div class="menu-hero">
        <h1>Discover Our Menu 🍽️</h1>
        <p class="mb-2">
            Freshly prepared food, authentic taste and unforgettable flavours.
        </p>

        @if(isset($branch))
            <small>
                <i class="bi bi-geo-alt-fill"></i>
                {{ $branch->branch_name }}
            </small>
        @endif
    </div>

    {{-- SEARCH --}}
    <form action="{{ route('customer.menu') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search your favourite food..."
                   value="{{ request('search') }}">

            <button class="btn btn-warning">
                <i class="bi bi-search"></i> Search
            </button>
        </div>
    </form>

    {{-- CATEGORIES --}}
    <h4 class="fw-bold mb-3">Food Categories</h4>

    <div class="mb-4">
        <a href="{{ route('customer.menu') }}"
           class="category-link {{ !request('category_id') ? 'active' : '' }}">
            All Items
        </a>

        @foreach($categories as $category)
            <a href="{{ route('customer.menu', ['category_id' => $category->id]) }}"
               class="category-link {{ request('category_id') == $category->id ? 'active' : '' }}">
                {{ $category->category_name }}
            </a>
        @endforeach
    </div>

    {{-- FOOD ITEMS --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Our Delicious Food</h4>

        <a href="{{ route('customer.cart') }}"
           class="btn btn-outline-warning">
            <i class="bi bi-cart3"></i> View Cart
        </a>
    </div>

    <div class="row g-4">

        @forelse($menuItems as $item)

            <div class="col-6 col-md-4 col-lg-3">

                <div class="menu-card">

                    <div class="menu-image">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}"
                                 alt="{{ $item->item_name ?? $item->name }}">
                        @else
                            <span style="font-size:75px;">🍲</span>
                        @endif
                    </div>

                    <div class="menu-info">

                        <h6 class="fw-bold">
                            {{ $item->item_name ?? $item->name }}
                        </h6>

                        @if(isset($item->description))
                            <p class="text-muted small mb-2">
                                {{ $item->description }}
                            </p>
                        @endif

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="menu-price">
                                ₹{{ number_format($item->price, 2) }}
                            </span>
                        </div>

                        <form action="{{ route('customer.cart.add') }}"
                              method="POST"
                              class="mt-3">
                            @csrf

                            <input type="hidden" name="menu_item_id"
                                   value="{{ $item->id }}">

                            <input type="hidden" name="quantity" value="1">

                            <button type="submit"
                                    class="btn btn-warning w-100 fw-bold">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-4 border">
                    <div style="font-size:65px;">🍽️</div>
                    <h5 class="fw-bold mt-3">No Food Items Found</h5>
                    <p class="text-muted">
                        Please explore another category.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

</div>

@endsection
