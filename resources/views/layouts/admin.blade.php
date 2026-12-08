<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Preloved Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #8C2438;
            --sidebar-hover: #701c2c;
            --accent-blue: #FCE8EA;
            --accent-dark: #8C2438;
            --accent-green: #E85D75;
            --accent-base: #FFF8F9;
            --primary: #B8324A;
        }
        body { background: #FFF8F9; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1010;
        }
        .sidebar-brand {
            padding: 1.5rem 1rem;
            background: linear-gradient(135deg, var(--sidebar-bg), var(--accent-green));
            font-size: 1.2rem;
            font-weight: 800;
            color: white;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .nav-label {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .1em;
            color: #FFDEE2;
            text-transform: uppercase;
            padding: 1rem 1.25rem .25rem;
        }
        .sidebar .nav-link {
            color: #ffdce1;
            padding: .6rem 1.25rem;
            border-radius: .5rem;
            margin: .1rem .75rem;
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: .88rem;
            transition: .2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--sidebar-hover);
            color: #fff;
            font-weight: 600;
        }
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #f2e1e4;
            padding: .85rem 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .content-body { padding: 1.75rem; flex: 1; }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar d-flex flex-column">
        <div class="sidebar-brand">
            <i class="bi bi-shield-lock-fill"></i> Preloved Admin
        </div>

        <div class="nav-label">Menu Utama</div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.shops.index') }}" class="nav-link {{ request()->routeIs('admin.shops.*') ? 'active' : '' }}">
                <i class="bi bi-shop"></i> Toko
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> User
            </a>
            <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Order
            </a>
        </nav>

        <div class="mt-auto p-3 border-top border-white border-opacity-25">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard Admin')</h5>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-globe"></i> Lihat Web
                </a>
                <span class="small text-muted fw-semibold">{{ Auth::user()->name }}</span>
            </div>
        </header>

        <main class="content-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
