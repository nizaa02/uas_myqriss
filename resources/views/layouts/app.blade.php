
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Myqriss')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <header class="topbar">
        <div class="brand">
            <i class="bi bi-qr-code"></i>
            <span>Myqriss</span>
        </div>

        <div class="user-label">Sistem Keuangan UMKM</div>
    </header>

    <div class="app-container">

        <aside class="sidebar">
            <h6 class="sidebar-heading">MENU UTAMA</h6>

            <nav class="sidebar-menu">

                <a href="{{ route('dashboard') }}"
                    class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('business.index') }}"
                    class="menu-link {{ request()->routeIs('business.*') ? 'active' : '' }}">
                    <i class="bi bi-shop"></i>
                    <span>Bisnis Saya</span>
                </a>

                <a href="{{ route('qris.index') }}"
                    class="menu-link {{ request()->routeIs('qris.*') ? 'active' : '' }}">
                    <i class="bi bi-qr-code"></i>
                    <span>QRISS</span>
                </a>

                <a href="{{ route('transactions.index') }}"
                    class="menu-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Transaksi</span>
                </a>

                <a href="{{ route('capital.index') }}"
                    class="menu-link {{ request()->routeIs('capital.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Modal</span>
                </a>

                <a href="{{ route('reports.index') }}"
                    class="menu-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Laporan</span>
                </a>

            </nav>

            <div class="sidebar-divider"></div>

            <h6 class="sidebar-heading settings-heading">PENGATURAN</h6>

            <nav class="sidebar-menu">
                <a href="{{ route('settings.index') }}"
                    class="menu-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>Pengaturan Akun</span>
                </a>
            </nav>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="menu-link"
                    style="border: none; background: none; width: 100%; text-align: left; cursor: pointer;">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>

        </aside>

        <main class="main-content">
            @yield('content')
        </main>

    </div>

</body>
</html>
