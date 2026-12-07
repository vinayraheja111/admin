
@extends('layouts.customer')

@section('title', 'Home')

@section('content')

<div class="page-container">

    {{-- Welcome Banner --}}
    <section class="welcome-banner mb-5">
        <div class="welcome-content">
            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                <i class="bi bi-stars"></i> Authentic Dhaba Taste
            </span>

            <h1>Hey {{ $customer->name }}!<br>What are you craving today?</h1>

            <p>
                Delicious food, fresh ingredients and the taste you love.
                Your next favourite meal is waiting for you!
            </p>

            <a href="#" class="food-btn">
                Explore Menu <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </section>

    {{-- Categories --}}
    <section class="mb-5">
        <div class="mb-4">
            <h4 class="section-heading">What are you craving? 😋</h4>
            <p class="section-subtitle">Explore your favourite food categories</p>
        </div>

        <div class="row g-3">
            @php
                $categories = [
                    ['icon' => '🍛', 'name' => 'North Indian'],
                    ['icon' => '🍕', 'name' => 'Pizza'],
                    ['icon' => '🍔', 'name' => 'Burgers'],
                    ['icon' => '🥟', 'name' => 'Momos'],
                    ['icon' => '🍜', 'name' => 'Chinese'],
                    ['icon' => '🍰', 'name' => 'Desserts'],
                ];
            @endphp

            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="category-card">
                        <div class="category-icon">
                            {{ $category['icon'] }}
                        </div>
                        <strong>{{ $category['name'] }}</strong>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Popular Food --}}
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="section-heading">Popular Dishes 🔥</h4>
                <p class="section-subtitle mb-0">A little something to make your day delicious</p>
            </div>
            <span class="text-muted small">Coming soon</span>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="food-card">
                    <img class="food-image"
                         src="https://images.unsplash.com/photo-1589302168068-964664d93dc0?auto=format&fit=crop&w=700&q=85"
                         alt="Biryani">
                    <div class="food-card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="food-label"><span class="veg-dot"></span>Food favourite</span>
                            <span class="food-label"><i class="bi bi-star-fill text-warning"></i> Popular</span>
                        </div>
                        <h6>Special Biryani</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="food-price">Discover soon</span>
                            <i class="bi bi-heart fs-5 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="food-card">
                    <img class="food-image"
                         src="https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?auto=format&fit=crop&w=700&q=85"
                         alt="Paneer curry">
                    <div class="food-card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="food-label"><span class="veg-dot"></span>Vegetarian</span>
                            <span class="food-label"><i class="bi bi-star-fill text-warning"></i> Popular</span>
                        </div>
                        <h6>Paneer Special</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="food-price">Discover soon</span>
                            <i class="bi bi-heart fs-5 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="food-card">
                    <img class="food-image"
                         src="https://images.unsplash.com/photo-1567188040759-fb8a883dc6d8?auto=format&fit=crop&w=700&q=85"
                         alt="Indian thali">
                    <div class="food-card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="food-label"><span class="veg-dot"></span>Full meal</span>
                            <span class="food-label"><i class="bi bi-star-fill text-warning"></i> Popular</span>
                        </div>
                        <h6>Special Thali</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="food-price">Discover soon</span>
                            <i class="bi bi-heart fs-5 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- Location section --}}
    <section class="coming-card">
        <div class="fs-1 mb-2">📍</div>
        <h5 class="fw-bold">Good food is closer than you think!</h5>
        <p class="mb-0">
            Next, we'll detect your location and find the nearest available
            dhaba branch for your delivery.
        </p>
    </section>

</div>

@endsection
