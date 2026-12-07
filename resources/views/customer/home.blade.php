@extends('layouts.customer')

@section('content')

<div class="container py-5">

    <div class="p-5 rounded-4 text-white"
         style="background: linear-gradient(120deg, #7f1d1d, #ea580c);">

        <h1 class="fw-bold">Delicious Food, Delivered Fresh!</h1>

        <p class="mt-3">
            Explore our menu and order your favourite food.
        </p>

        <a href="#popular-items" class="btn btn-light mt-3">
            Explore Menu
        </a>

    </div>

    <div class="mt-5" id="popular-items">

        <h2 class="fw-bold mb-4">Popular Food Items</h2>

        <div class="row g-4">

            @foreach([
                ['name' => 'Butter Chicken', 'price' => 250],
                ['name' => 'Paneer Tikka', 'price' => 200],
                ['name' => 'Dal Makhani', 'price' => 180],
                ['name' => 'Tandoori Roti', 'price' => 15],
            ] as $item)

                <div class="col-md-3">

                    <div class="card h-100 shadow-sm border-0">

                        <div class="card-body">

                            <h5 class="fw-bold">
                                {{ $item['name'] }}
                            </h5>

                            <p class="text-danger fw-bold">
                                ₹{{ $item['price'] }}
                            </p>

                            <button class="btn btn-danger w-100" disabled>
                                Add to Cart
                            </button>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</div>

@endsection