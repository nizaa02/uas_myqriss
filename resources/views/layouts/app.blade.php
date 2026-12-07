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
    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="#">
                <span style="color: #318BCB;">My</span>qriss</a>
            <div class="ms-auto">
                <span class="text-secondary">Sistem Keuangan UMKM</span>
            </div>
        </div>
    </nav>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-2 bg-white min-vh-100 shadow-sm p-3">
                <h6 class="text-secondary mb-3">MENU UTAMA</h6>

                <ul class="nav flex-column gap-2">
                    <li class="nav-item">
                        <a href="#" class="nav-link active">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link text-dark">Bisnis Saya</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link text-dark">Transaksi</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link text-dark">Modal</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link text-dark">Laporan</a>
                    </li>
                </ul>
            </aside>
            <main class="col-md-10 p-4">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>