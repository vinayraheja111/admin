
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Delivery Partner') - Dhaba Express</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'DM Sans', sans-serif;
        }

        body {
            background: #f5f6fa;
            margin: 0;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #1f2937;
            color: white;
            padding: 22px 16px;
            z-index: 1000;
            overflow-y: auto;
            transition: 0.3s;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
            padding: 8px 12px 28px;
            color: #fb923c;
        }

        .sidebar-label {
            color: #9ca3af;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 15px 12px 8px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 5px;
            text-decoration: none;
            color: #d1d5db;
            border-radius: 9px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #ea580c;
            color: white;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }

        .page-content {
            padding: 30px;
        }

        .profile-circle {
            width: 40px;
            height: 40px;
            background: #ffedd5;
            color: #ea580c;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 700;
        }

        .mobile-toggle {
            display: none;
            border: 0;
            background: transparent;
            font-size: 25px;
        }

        @media(max-width: 991px) {
            .sidebar {
                left: -260px;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block;
            }

            .page-content {
                padding: 18px;
            }

            .topbar {
                padding: 0 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <i class="bi bi-bicycle"></i>
            Dhaba Express
        </div>

        <div class="sidebar-label">DELIVERY PANEL</div>

        <a href="{{ route('delivery.dashboard') }}"
           class="{{ request()->routeIs('delivery.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

       <a href="{{ route('delivery.assignments') }}"
           class="{{ request()->routeIs('delivery.assignments') ? 'active' : '' }}">
            <i class="bi bi-bell"></i>
            New Assignments
        </a>

       <a href="{{ route('delivery.deliveries.index') }}"
           class="{{ request()->routeIs('delivery.deliveries.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            My Deliveries
        </a>

        <a href="{{ route('delivery.history') }}">
            <i class="bi bi-clock-history"></i>
            <span>Delivery History</span>
        </a>

        <div class="sidebar-label">ACCOUNT</div>

        <a href="{{ route('delivery.earnings') }}">
            <i class="bi bi-wallet2"></i>
            <span>My Earnings</span>
        </a>

        <a href="{{ route('delivery.profile') }}">
            <i class="bi bi-person-circle"></i>
            <span>My Profile</span>
        </a>

        <a href="#">
            <i class="bi bi-gear"></i>
            Settings
        </a>

        <div class="mt-4 pt-3 border-top border-secondary">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="btn text-white w-100 text-start">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>
        </div>

    </aside>


    {{-- Main Content --}}
    <main class="main-content">

        {{-- Topbar --}}
        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="mobile-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h5 class="fw-bold mb-0">
                        @yield('page-heading', 'Dashboard')
                    </h5>

                    <small class="text-muted">
                        @yield('page-description', 'Welcome to your delivery panel')
                    </small>
                </div>

            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end d-none d-sm-block">
                    <div class="fw-bold">
                        {{ Auth::user()->name }}
                    </div>
                    <small class="text-muted">Delivery Partner</small>
                </div>

                <div class="profile-circle">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

            </div>

        </header>


        {{-- Page Content --}}
        <section class="page-content">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </section>

    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
    </script>

    @stack('scripts')

</body>
</html>
