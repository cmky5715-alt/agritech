<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AgriTech') | Pertanian & Rantai Pasok</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link font-weight-bold text-success">Sistem Informasi Pertanian & Rantai Pasok</span>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            @auth
            <li class="nav-item d-flex align-items-center mr-3">
                <span class="text-dark">
                    <i class="fas fa-user-circle text-success mr-1"></i>
                    {{ auth()->user()->name }}
                    <span class="badge badge-success ml-1 text-uppercase">{{ auth()->user()->role }}</span>
                </span>
            </li>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm mt-1">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </form>
            </li>
            @endauth
        </ul>
    </nav>

    <!-- Main Sidebar -->
    <aside class="main-sidebar sidebar-dark-success elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link text-center">
            <i class="fas fa-seedling text-success ml-2 mr-1"></i>
            <span class="brand-text font-weight-light"><strong>AgriTech</strong> Supply</span>
        </a>
        <div class="sidebar">
            @auth
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>
                <div class="info">
                    <span class="d-block text-white font-weight-bold">{{ auth()->user()->name }}</span>
                    <small class="text-success text-uppercase">{{ auth()->user()->role }}</small>
                </div>
            </div>
            @endauth

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">HULU PERTANIAN</li>
                    <li class="nav-item">
                        <a href="{{ route('petani.index') }}" class="nav-link {{ request()->routeIs('petani.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i><p>Data Petani</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('lahan.index') }}" class="nav-link {{ request()->routeIs('lahan.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-map-marked-alt"></i><p>Data Lahan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('produk.index') }}" class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-box-open"></i><p>Produk / Komoditas</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pupuk.index') }}" class="nav-link {{ request()->routeIs('pupuk.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-flask"></i><p>Pupuk & Pemupukan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('panen.index') }}" class="nav-link {{ request()->routeIs('panen.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tractor"></i><p>Hasil Panen</p>
                        </a>
                    </li>

                    <li class="nav-header">HILIR & RANTAI PASOK</li>
                    <li class="nav-item">
                        <a href="{{ route('distributor.index') }}" class="nav-link {{ request()->routeIs('distributor.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-store"></i><p>Distributor</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pesanan.index') }}" class="nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-shopping-cart"></i><p>Pesanan & Bayar</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pengiriman.index') }}" class="nav-link {{ request()->routeIs('pengiriman.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-truck"></i><p>Pengiriman Logistik</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('ulasan.index') }}" class="nav-link {{ request()->routeIs('ulasan.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-star"></i><p>Ulasan Produk</p>
                        </a>
                    </li>

                    <li class="nav-header">INTEGRASI & SISTEM</li>
                    <li class="nav-item">
                        <a href="{{ route('whatsapp.index') }}" class="nav-link {{ request()->routeIs('whatsapp.*') ? 'active' : '' }}">
                            <i class="nav-icon fab fa-whatsapp"></i><p>WA Fonnte</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-pdf"></i><p>Laporan PDF & Excel</p>
                        </a>
                    </li>
                    @if(auth()->check() && auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-shield"></i><p>Manajemen User</p>
                        </a>
                    </li>
                    @endif
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('page-title', 'Dashboard')</h1>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('warning') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-times-circle mr-1"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer text-sm">
        <strong>AgriTech Supply Chain</strong> &copy; {{ date('Y') }} — Sistem Pertanian & Rantai Pasok Terpadu.
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>
