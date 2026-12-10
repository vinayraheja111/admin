
@extends('layouts.customer')

@section('title', 'Home - Dhaba')

@section('content')

<style>
    .home-hero {
        background: linear-gradient(110deg, #21150f 0%, #512b18 55%, #9b4b1c 100%);
        border-radius: 25px;
        padding: 65px 45px;
        color: white;
        position: relative;
        overflow: hidden;
        min-height: 360px;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 570px;
    }

    .hero-content h1 {
        font-size: 48px;
        font-weight: 800;
        line-height: 1.15;
    }

    .hero-content h1 span {
        color: #ffb347;
    }

    .hero-food {
        position: absolute;
        right: 45px;
        top: 35px;
        font-size: 190px;
        filter: drop-shadow(0 15px 20px #0005);
    }

    .orange-btn {
        background: #ff8c32;
        color: white;
        border: none;
        padding: 13px 27px;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
    }

    .orange-btn:hover {
        background: #ed7418;
        color: white;
    }

    .section-heading {
        font-size: 27px;
        font-weight: 800;
        color: #29211c;
    }

    .category-card {
        background: white;
        border-radius: 16px;
        padding: 22px 12px;
        text-align: center;
        border: 1px solid #f1e9e2;
        transition: .25s;
        height: 100%;
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px #00000012;
    }

    .category-icon {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: #fff1e4;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto auto 12px;
        font-size: 32px;
    }

    .food-card {
        border: 1px solid #f0e8e1;
        border-radius: 17px;
        overflow: hidden;
        background: white;
        height: 100%;
        transition: .25s;
    }

    .food-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px #00000012;
    }

    .food-image {
        height: 185px;
        background: #fff1e4;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .food-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .food-image .food-placeholder {
        font-size: 75px;
    }

    .food-info {
        padding: 17px;
    }

    .food-price {
        color: #e87520;
        font-size: 19px;
        font-weight: 800;
    }

    .offer-banner {
        background: linear-gradient(100deg, #f36b21, #ff9d43);
        color: white;
        border-radius: 20px;
        padding: 32px;
    }

    .location-pill {
        display: inline-block;
        background: #fff;
        border: 1px solid #eee;
        padding: 10px 16px;
        border-radius: 30px;
        color: #39302a;
        font-size: 14px;
    }

    @media(max-width: 768px) {
        .home-hero {
            padding: 40px 25px;
        }

        .hero-content h1 {
            font-size: 35px;
        }

        .hero-food {
            opacity: .2;
            right: 5px;
            top: 90px;
            font-size: 130px;
        }
    }
</style>

<div class="container py-4">

    {{-- HERO SECTION --}}
    <section class="home-hero mb-5">

        <div class="hero-content">

            <span class="badge bg-warning text-dark mb-3 px-3 py-2">
                FRESH FOOD • GREAT TASTE
            </span>

            <h1>
                Good Food.<br>
                <span>Good Mood.</span>
                Delivered.
            </h1>

            <p class="mt-3 mb-4 text-white-50">
                Enjoy delicious food made with love.
                Order your favourites and get them delivered fresh to your doorstep.
            </p>

            <a href="{{ route('customer.menu') }}" class="orange-btn">
                Explore Menu <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="hero-food">🍛</div>

    </section>


    {{-- LOCATION SECTION --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-5">

        <div>
            <small class="text-muted">YOUR SELECTED RESTAURANT</small>

            <h5 class="fw-bold mb-1">
                <i class="bi bi-geo-alt-fill text-danger"></i>
                {{ $branch->branch_name ?? 'No branch available' }}
            </h5>

            <small class="text-muted">
                {{ $branch->address ?? 'Please check back later.' }}
            </small>
        </div>

        <a href="{{ route('customer.menu') }}" class="location-pill text-decoration-none">
            <i class="bi bi-shop text-warning"></i>
            View Menu
        </a>

    </div>


    {{-- CATEGORIES --}}
    <section class="mb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="section-heading mb-1">Explore Categories</h2>
                <p class="text-muted mb-0">What are you craving today?</p>
            </div>

            <a href="{{ route('customer.menu') }}" class="text-decoration-none fw-bold text-warning">
                View All <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="row g-3">

            @forelse($categories as $category)

                <div class="col-6 col-md-3 col-lg-3">

                    <a href="{{ route('customer.menu', ['category_id' => $category->id]) }}"
                       class="text-decoration-none text-dark">

                        <div class="category-card">

                            <div class="category-icon">
                                🍽️
                            </div>

                            <h6 class="fw-bold mb-0">
                                {{ $category->category_name }}
                            </h6>

                        </div>

                    </a>

                </div>

            @empty

                <div class="col-12">
                    <p class="text-muted">Categories will appear here soon.</p>
                </div>

            @endforelse

        </div>

    </section>


    {{-- POPULAR FOOD --}}
    <section class="mb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="section-heading mb-1">Popular Dishes</h2>
                <p class="text-muted mb-0">Our delicious customer favourites</p>
            </div>

            <a href="{{ route('customer.menu') }}" class="text-decoration-none fw-bold text-warning">
                View All <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="row g-4">

            @forelse($popularItems as $item)

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="food-card">

                        <div class="food-image">

                            @if(!empty($item->image))
                                <img src="{{ asset('storage/' . $item->image) }}"
                                     alt="{{ $item->item_name ?? $item->name }}">
                            @else
                                <div class="food-placeholder">🍲</div>
                            @endif

                        </div>

                        <div class="food-info">

                            <h6 class="fw-bold mb-2">
                                {{ $item->item_name ?? $item->name }}
                            </h6>

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="food-price">
                                    ₹{{ number_format($item->price, 2) }}
                                </span>

                                <a href="{{ route('customer.menu') }}"
                                   class="btn btn-sm btn-outline-warning rounded-pill">
                                    View <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-light border">
                        Delicious dishes are coming soon!
                    </div>
                </div>

            @endforelse

        </div>

    </section>


    {{-- OFFER BANNER --}}
    <section class="offer-banner mb-5">

        <div class="row align-items-center">

            <div class="col-md-8">

                <span class="badge bg-light text-dark mb-3">
                    SPECIAL FOOD EXPERIENCE
                </span>

                <h2 class="fw-bold">
                    Craving Something Delicious?
                </h2>

                <p class="mb-4">
                    Explore our menu and find your next favourite meal.
                </p>

                <a href="{{ route('customer.menu') }}"
                   class="btn btn-light fw-bold px-4 py-2">
                    Order Now <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="col-md-4 text-center">
                <div style="font-size:110px;">🍕</div>
            </div>

        </div>

    </section>

</div>

@endsection
