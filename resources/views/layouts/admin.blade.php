
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Super Admin') - Dhaba</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'DM Sans', sans-serif; }

        body {
            background: #f6f7fb;
            color: #202433;
            margin: 0;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fff;
            border-right: 1px solid #eee;
            padding: 25px 17px;
            z-index: 100;
            overflow-y: auto;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: #f26b35;
            padding: 0 12px;
            margin-bottom: 38px;
        }

        .brand small {
            display: block;
            font-size: 11px;
            color: #9297a5;
            letter-spacing: 2px;
        }

        .menu-label {
            font-size: 10px;
            color: #a0a4af;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 13px;
            margin: 23px 0 10px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            margin-bottom: 5px;
            border-radius: 9px;
            text-decoration: none;
            color: #747989;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-link-custom i { font-size: 17px; }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            background: #fff0e9;
            color: #f26b35;
        }

        .main {
            margin-left: 255px;
            padding: 30px 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 800;
            margin: 0;
        }

        .subtitle {
            font-size: 13px;
            color: #9297a5;
            margin-top: 5px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #fff0e9;
            color: #f26b35;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 11px;
            color: #999;
        }

        @media(max-width: 900px) {
            .sidebar { width: 75px; padding: 20px 10px; }
            .brand { font-size: 0; padding: 0 10px; }
            .brand:before { content: "D"; font-size: 25px; }
            .brand small, .nav-link-custom span, .menu-label { display: none; }
            .nav-link-custom { justify-content: center; }
            .main { margin-left: 75px; padding: 22px 15px; }
        }
    </style>

    @stack('styles')
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        DHABA.
        <small>SUPER ADMIN PANEL</small>
    </div>

    <div class="menu-label">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}"
       class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <div class="menu-label">MANAGEMENT</div>

    <a href="{{ route('admin.states.index') }}" class="nav-link-custom {{ request()->routeIs('admin.states.*') ? 'active' : '' }}">
        <i class="bi bi-geo-alt"></i>
        <span>States</span>
    </a>

    <a href="{{ route('admin.cities.index') }}" class="nav-link-custom {{ request()->routeIs('admin.cities.*') ? 'active' : '' }}">
        <i class="bi bi-buildings"></i>
        <span>Cities</span>
    </a>

    <a href="{{ route('admin.branches.index') }}"
       class="nav-link-custom {{ request()->routeIs('admin.branches.*') ? 'active' : '' }}">
        <i class="bi bi-shop"></i>
        <span>Branches</span>
    </a>

    <a href="{{ route('admin.owners.index') }}" class="nav-link-custom {{ request()->routeIs('admin.owners.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i>
        <span>Restaurant Owners</span>
    </a>

   <a href="{{ route('admin.delivery-partners.index') }}" class="{{ request()->routeIs('admin.delivery-partners.*') ? 'active' : '' }} nav-link-custom">
        <i class="bi bi-bicycle"></i>
        Delivery Partners
    </a>

    <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }} nav-link-custom">
        <i class="bi bi-people"></i> 
        <span>Customers</span>
    </a>

    <div class="menu-label">BUSINESS</div>

    <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }} nav-link-custom">
        <i class="bi bi-receipt"></i>
        <span>All Orders</span>
    </a>

    <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }} nav-link-custom">
        <i class="bi bi-credit-card"></i>
        <span>Payments</span>
    </a>

    <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }} nav-link-custom">
        <i class="bi bi-bar-chart-line"></i>
        <span>Reports & Analytics</span>
    </a>

    <div class="menu-label">SYSTEM</div>

   <a href="{{ route('admin.settings.index') }}"
       class="nav-link-custom {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i>
        <span>Settings</span>
    </a>

    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf
        <button type="submit" class="nav-link-custom border-0 bg-transparent w-100 text-start">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </button>
    </form>

</aside>


<main class="main">

    <div class="topbar">

        <div>
            <h1 class="page-title">@yield('page-heading', 'Dashboard')</h1>
            <div class="subtitle">@yield('page-description', 'Manage your business')</div>
        </div>

        <div class="profile">
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <div class="profile-name">{{ auth()->user()->name }}</div>
                <div class="profile-role">Super Administrator</div>
            </div>
        </div>

    </div>

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
