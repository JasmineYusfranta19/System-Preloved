<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel') — Preloved.id</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            --bs-primary: #B8324A;
            --bs-primary-rgb: 184, 50, 74;
        }
        body { background: #FFF8F9; font-family: 'Poppins', 'Segoe UI', sans-serif; }
        .btn-primary {
            --bs-btn-bg: #B8324A;
            --bs-btn-border-color: #B8324A;
            --bs-btn-hover-bg: #8C2438;
            --bs-btn-hover-border-color: #8C2438;
            --bs-btn-active-bg: #701c2c;
            --bs-btn-active-border-color: #701c2c;
        }
        .btn-outline-primary {
            --bs-btn-color: #B8324A;
            --bs-btn-border-color: #B8324A;
            --bs-btn-hover-bg: #B8324A;
            --bs-btn-hover-border-color: #B8324A;
            --bs-btn-active-bg: #8C2438;
            --bs-btn-active-border-color: #8C2438;
        }
        .text-primary { color: #B8324A !important; }
        .border-primary { border-color: #B8324A !important; }
        .form-control:focus, .form-select:focus {
            border-color: #E85D75;
            box-shadow: 0 0 0 .2rem rgba(184, 50, 74, .18);
        }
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
            padding: 1.35rem 1rem;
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
    <x-panel-sidebar />

    <div class="main-content">
        <header class="topbar">
            <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-3">
                @if(Auth::user()?->isSeller() && Auth::user()?->shop)
                    <a href="{{ route('shops.show', Auth::user()->shop->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-shop"></i> Lihat Toko
                    </a>
                @else
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-globe"></i> Lihat Web
                    </a>
                @endif
                <span class="small text-muted fw-semibold">{{ Auth::user()?->name }}</span>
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
