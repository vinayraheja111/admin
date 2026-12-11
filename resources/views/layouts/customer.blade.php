
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Dhaba Express</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #fffaf6;
            color: #29221d;
            font-family: 'DM Sans', sans-serif;
        }

        .customer-navbar {
            background: white;
            padding: 17px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f2e9e2;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .customer-logo {
            color: #ed5928;
            font-size: 24px;
            font-weight: 800;
            text-decoration: none;
        }

        .customer-logo i { color: #f29b35; }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            color: #62574e;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover { color: #ed5928; }

        .profile-pill {
            background: #fff1e9;
            padding: 9px 15px;
            border-radius: 30px;
            color: #d94e23;
            font-size: 13px;
            font-weight: 700;
        }

        .page-container {
            max-width: 1250px;
            margin: auto;
            padding: 35px 25px 60px;
        }

        .welcome-banner {
            min-height: 300px;
            border-radius: 24px;
            padding: 45px;
            color: white;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(90deg, rgba(54,23,10,.94), rgba(54,23,10,.35)),
                url('https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1400&q=85') center/cover;
        }

        .welcome-content { max-width: 550px; position: relative; z-index: 2; }

        .welcome-banner h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 48px);
            margin: 12px 0;
        }

        .welcome-banner p {
            color: #f5e8df;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .food-btn {
            display: inline-block;
            background: #f16b32;
            color: white;
            text-decoration: none;
            padding: 13px 23px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
        }

        .food-btn:hover { background: #db5123; color: white; }

        .section-heading {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .section-subtitle {
            color: #91857b;
            font-size: 13px;
        }

        .category-card {
            background: white;
            border: 1px solid #f2e9e2;
            border-radius: 16px;
            padding: 20px 12px;
            text-align: center;
            height: 100%;
            transition: .2s;
        }

        .category-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(70,40,20,.07);
        }

        .category-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 12px;
            border-radius: 50%;
            background: #fff0e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .category-card strong { font-size: 14px; }

        .food-card {
            background: white;
            border-radius: 17px;
            overflow: hidden;
            border: 1px solid #f1e8e1;
            height: 100%;
            transition: .2s;
        }

        .food-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(70,40,20,.08);
        }

        .food-image {
            height: 185px;
            width: 100%;
            object-fit: cover;
        }

        .food-card-body { padding: 17px; }

        .food-card h6 {
            font-weight: 800;
            margin-bottom: 7px;
        }

        .food-price {
            color: #e95c2c;
            font-size: 17px;
            font-weight: 800;
        }

        .food-label {
            color: #8d8279;
            font-size: 12px;
        }

        .veg-dot {
            display: inline-block;
            height: 10px;
            width: 10px;
            border: 1px solid #269b54;
            position: relative;
            margin-right: 5px;
        }

        .veg-dot:after {
            content: '';
            position: absolute;
            width: 5px;
            height: 5px;
            background: #269b54;
            border-radius: 50%;
            top: 1.5px;
            left: 1.5px;
        }

        .coming-card {
            border: 1px dashed #f0c8b2;
            background: #fff5ee;
            border-radius: 17px;
            padding: 25px;
            text-align: center;
            color: #8b6b59;
        }

        .customer-footer {
            text-align: center;
            padding: 25px;
            background: white;
            border-top: 1px solid #f2e9e2;
            color: #95877d;
            font-size: 13px;
        }

        @media(max-width: 700px) {
            .customer-navbar { padding: 15px 18px; }
            .nav-links { gap: 12px; }
            .nav-links .nav-text { display: none; }
            .page-container { padding: 22px 15px 40px; }
            .welcome-banner { padding: 28px 23px; min-height: 280px; }
            .welcome-banner h1 { font-size: 34px; }
        }
    </style>

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold text-danger" href="{{ route('customer.home') }}">
            <i class="bi bi-shop"></i> Dhaba Express
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#customerNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="customerNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Menu
                    </a>
                </li>

                 <li class="nav-item">
                     <a href="{{ route('customer.orders') }}" class="nav-link">
                        <i class="bi bi-bag-check"></i> My Orders
                    </a>
                 </li>

                <li class="nav-item">

                    <a href="{{ route('customer.cart') }}"
                       class="btn btn-outline-warning position-relative">

                        <i class="bi bi-cart3"></i> My Cart

                        @php
                            $cartCount = collect(session('cart', []))
                                ->reject(fn($item, $key) => $key === '_branch_id')
                                ->sum('quantity');
                        @endphp

                        @if($cartCount > 0)
                            <span class="badge bg-danger">
                                {{ $cartCount }}
                            </span>
                        @endif

                    </a>
                 </li>

                @if(Auth::check() && Auth::user()->role === 'customer')

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-person-circle"></i>
                            {{ Auth::user()->name }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm">
                                Logout
                            </button>
                        </form>
                    </li>

                @else

                    <li class="nav-item">
                        <a href="{{ route('customer.login') }}"
                           class="btn btn-danger btn-sm px-4">
                            Login
                        </a>
                    </li>

                @endif

            </ul>

        </div>
    </div>
</nav>

@yield('content')

<footer class="customer-footer">
    © {{ date('Y') }} Dhaba Express. Made with
    <i class="bi bi-heart-fill text-danger"></i> for food lovers.
</footer>

@stack('scripts')
</body>
</html>
