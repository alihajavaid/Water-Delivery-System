<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - OasisFlow</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #0099ff;
            --secondary: #00cfff;
            --light: #f5fbff;
            --dark: #1a1a1a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, var(--light) 0%, #ffffff 100%);
            color: var(--dark);
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 153, 255, 0.1);
            border-bottom: 1px solid rgba(0, 153, 255, 0.2);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            box-shadow: 0 4px 15px rgba(0, 153, 255, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 153, 255, 0.4);
            color: white;
        }

        .card {
            border: none;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 153, 255, 0.1);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 153, 255, 0.2);
        }

        .sidebar {
            background: white;
            border-right: 1px solid rgba(0, 153, 255, 0.2);
            min-height: 100vh;
        }

        .sidebar-item {
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
            color: #666;
        }

        .sidebar-item:hover,
        .sidebar-item.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }

        .badge-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('public.home') }}">💧 OasisFlow</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <span class="nav-link">{{ auth()->user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            @auth
            <div class="col-lg-2 d-none d-lg-block sidebar mt-3">
                @if(auth()->user()->isAdmin())
                    <div class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none d-block">
                            <i class="fas fa-chart-line me-2"></i> Dashboard
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('admin.customers.index') }}" class="text-decoration-none d-block">
                            <i class="fas fa-users me-2"></i> Customers
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('admin.drivers.index') }}" class="text-decoration-none d-block">
                            <i class="fas fa-car me-2"></i> Drivers
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('admin.orders.index') }}" class="text-decoration-none d-block">
                            <i class="fas fa-shopping-cart me-2"></i> Orders
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('admin.products.index') }}" class="text-decoration-none d-block">
                            <i class="fas fa-box me-2"></i> Products
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('admin.finance.dashboard') }}" class="text-decoration-none d-block">
                            <i class="fas fa-dollar-sign me-2"></i> Finance
                        </a>
                    </div>
                @elseif(auth()->user()->isDriver())
                    <div class="sidebar-item">
                        <a href="{{ route('driver.dashboard') }}" class="text-decoration-none d-block">
                            <i class="fas fa-home me-2"></i> Dashboard
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('driver.assignments') }}" class="text-decoration-none d-block">
                            <i class="fas fa-tasks me-2"></i> Assignments
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('driver.earnings') }}" class="text-decoration-none d-block">
                            <i class="fas fa-money-bill me-2"></i> Earnings
                        </a>
                    </div>
                @else
                    <div class="sidebar-item">
                        <a href="{{ route('customer.dashboard') }}" class="text-decoration-none d-block">
                            <i class="fas fa-home me-2"></i> Dashboard
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('customer.orders.create') }}" class="text-decoration-none d-block">
                            <i class="fas fa-plus-circle me-2"></i> New Order
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('customer.orders.index') }}" class="text-decoration-none d-block">
                            <i class="fas fa-shopping-bag me-2"></i> My Orders
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('customer.wallet.index') }}" class="text-decoration-none d-block">
                            <i class="fas fa-wallet me-2"></i> Wallet
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('customer.addresses.index') }}" class="text-decoration-none d-block">
                            <i class="fas fa-map-marker-alt me-2"></i> Addresses
                        </a>
                    </div>
                    <div class="sidebar-item">
                        <a href="{{ route('customer.profile') }}" class="text-decoration-none d-block">
                            <i class="fas fa-user me-2"></i> Profile
                        </a>
                    </div>
                @endif
            </div>
            @endauth

            <div class="col-lg-@auth 10 @else 12 @endauth mt-3 mb-5">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

    @yield('scripts')
</body>
</html>
