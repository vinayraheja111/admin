
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Owner Panel') | Dhaba</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'DM Sans', sans-serif; }

        body {
            margin: 0;
            background: #f7f8fc;
            color: #252a35;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fff;
            border-right: 1px solid #eee;
            padding: 22px 16px;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: #f47721;
            padding: 5px 12px 28px;
        }

        .brand span {
            color: #252a35;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 700;
            color: #a0a5b1;
            padding: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            color: #626979;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #fff1e7;
            color: #f47721;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .main {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: #fff;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .content {
            padding: 30px;
        }

        .page-title {
            font-size: 23px;
            font-weight: 800;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff1e7;
            color: #f47721;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .content {
                padding: 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-egg-fried"></i> Dhaba<span>Panel</span>
        </div>

        <div class="menu-label">Main Menu</div>

        <a href="{{ route('owner.dashboard') }}"
           class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="{{ route('owner.branches.index') }}"
           class="{{ request()->routeIs('owner.branches.*') ? 'active' : '' }}">
            <i class="bi bi-shop"></i> My Branches
        </a>

        <a href="{{ route('owner.categories.index') }}"
           class="{{ request()->routeIs('owner.categories.*') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Categories
        </a>

       <a href="{{ route('owner.menu-items.index') }}"
           class="{{ request()->routeIs('owner.menu-items.*') ? 'active' : '' }}">
            <i class="bi bi-journal-richtext"></i>
            <span>Menu Management</span>
        </a>

        <li class="nav-item">
            <a href="{{ route('owner.banners.index') }}"
               class="nav-link {{ request()->routeIs('owner.banners.*') ? 'active' : '' }}">
                <i class="fas fa-images"></i>
                <span>Banner Management</span>
            </a>
        </li>

        <a href="{{ route('owner.orders.index') }}"
           class="{{ request()->routeIs('owner.orders.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Orders</span>
        </a>

       <a href="{{ route('owner.payments.index') }}"
           class="{{ request()->routeIs('owner.payments.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i>
            <span>Payments</span>
        </a>

        <a href="{{ route('owner.reports.index') }}"
           class="{{ request()->routeIs('owner.reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i>
            <span>Reports</span>
        </a>

        <div class="menu-label">Account</div>

       <a href="{{ route('owner.profile.index') }}"
           class="{{ request()->routeIs('owner.profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>My Profile</span>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="btn w-100 text-start mt-2"
                style="color:#dc3545;font-weight:600;">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>

    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <div class="page-title">@yield('page-heading', 'Dashboard')</div>
                <small class="text-muted">@yield('page-description', 'Welcome to your owner panel')</small>
            </div>

            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <span>{{ auth()->user()->name }}</span>
            </div>
        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>
