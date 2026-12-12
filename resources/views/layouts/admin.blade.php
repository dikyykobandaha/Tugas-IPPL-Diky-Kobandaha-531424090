<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') &middot; QRMenu</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-body">
    <aside class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
        <div class="sidebar-brand">
            <span class="brand-mark"><i class="bi bi-qr-code"></i></span>
            <div>
                <div class="brand-name" id="adminSidebarLabel">QRMenu</div>
                <div class="brand-sub">Panel Admin</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-label">Menu Utama</span>
            <a href="{{ route('admin.dashboard') }}"
               class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.menus.index') }}"
               class="nav-item {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                <i class="bi bi-card-list"></i> Kelola Menu
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Kategori Menu
            </a>
            <a href="{{ route('admin.qrcode.index') }}"
               class="nav-item {{ request()->routeIs('admin.qrcode.*') ? 'active' : '' }}">
                <i class="bi bi-qr-code-scan"></i> QR Code
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="admin-user">
                <i class="bi bi-person-circle"></i>
                <div class="admin-user-info">
                    <span>{{ auth()->user()->name }}</span>
                    <small>{{ auth()->user()->email }}</small>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-logout w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka navigasi">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-actions">
                <a href="{{ route('menu.index') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-brand">
                    <i class="bi bi-box-arrow-up-right"></i> <span class="d-none d-sm-inline">Lihat Menu</span>
                </a>
            </div>
        </header>

        <main class="admin-content">
            @include('admin.partials.flash')
            @yield('content')
        </main>
    </div>

    @include('admin.partials.delete-modal')

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>
