<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'POS System'))</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom styles for sidebar -->
    <style>
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            min-height: 100vh;
            background: #343a40;
            color: #fff;
            transition: all 0.3s;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 999;
        }

        #sidebar.active {
            margin-left: -250px;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #2c3136;
        }

        #sidebar ul.components {
            padding: 20px 0;
            border-bottom: 1px solid #4f5962;
        }

        #sidebar ul p {
            color: #fff;
            padding: 10px;
        }

        #sidebar ul li a {
            padding: 10px 15px;
            font-size: 1.1em;
            display: block;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        #sidebar ul li a:hover,
        #sidebar ul li a.active {
            color: #fff;
            background: #007bff;
        }

        #sidebar ul li a i {
            margin-right: 10px;
        }

        #sidebar .sidebar-user {
            padding: 20px;
            border-top: 1px solid #4f5962;
        }

        #content {
            width: 100%;
            min-height: 100vh;
            transition: all 0.3s;
        }

        #sidebarCollapse {
            width: 40px;
            height: 40px;
            background: #f8f9fa;
            cursor: pointer;
            margin-right: 15px;
        }

        #sidebarCollapse i {
            color: #6c757d;
        }

        @media (max-width: 768px) {
            #sidebar {
                margin-left: -250px;
            }
            #sidebar.active {
                margin-left: 0;
            }
            #sidebarCollapse span {
                display: none;
            }
        }

        .content-wrapper {
            padding: 15px;
            background-color: #f8f9fa;
        }

        .menu-section {
            margin-top: 15px;
            padding-left: 15px;
            color: #adb5bd;
            font-size: 0.8em;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="wrapper d-flex align-items-stretch">
        <!-- Sidebar -->
        @auth
        <nav id="sidebar">
            <div class="sidebar-header">
                <h4>S-KASIR</h4>
            </div>

            <ul class="list-unstyled components">
                <li>
                    <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('transactions.index') }}" class="{{ request()->is('transactions*') ? 'active' : '' }}">
                        <i class="fas fa-cash-register"></i> Transaksi
                    </a>
                </li>
                <li>
                    <a href="{{ route('transactions.create') }}" class="{{ request()->is('transactions/create') ? 'active' : '' }}">
                        <i class="fas fa-plus-circle"></i> Transaksi Baru
                    </a>
                </li>


                <li>
                    <a href="{{ route('products.index') }}" class="{{ request()->is('products*') && !request()->is('products/create') ? 'active' : '' }}">
                        <i class="fas fa-box"></i> Produk
                    </a>
                </li>
                <li>
                    <a href="{{ route('products.create') }}" class="{{ request()->is('products/create') ? 'active' : '' }}">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </a>
                </li>
                <li>
                    <a href="{{ route('categories.index') }}" class="{{ request()->is('categories*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i> Kategori
                    </a>
                </li>

                @if(auth()->user()->isAdmin())
                <div class="menu-section">Administrasi</div>
                <li>
                    <a href="{{ route('users.index') }}" class="{{ request()->is('users*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Users
                    </a>
                </li>
                @endif
            </ul>

            <div class="sidebar-user">
                <div class="d-flex align-items-center mb-3">
                    <div class="me-3">
                        <i class="fas fa-user-circle fa-2x"></i>
                    </div>
                    <div>
                        <p class="mb-0">{{ Auth::user()->name }}</p>
                        <small>{{ Auth::user()->isAdmin() ? 'Administrator' : 'Cashier' }}</small>
                    </div>
                </div>
                <a href="{{ route('logout') }}"
                   class="btn btn-outline-light btn-sm w-100"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> {{ __('Logout') }}
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </nav>
        @endauth

        <!-- Page Content -->
        <div id="content">
            @auth
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="navbar-btn">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="navbar-brand">@yield('title', 'POS System')</span>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('products.index') }}">
                                    <i class="fas fa-box"></i> Produk
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('transactions.create') }}">
                                    <i class="fas fa-plus-circle"></i> Penjualan Baru
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            @else
            <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
                <div class="container">
                    <a class="navbar-brand" href="{{ url('/') }}">
                        {{ config('app.name', 'POS System') }}
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto">
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </nav>
            @endauth

            <div class="content-wrapper">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Sidebar Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            if (sidebarCollapse) {
                sidebarCollapse.addEventListener('click', function() {
                    document.getElementById('sidebar').classList.toggle('active');
                });
            }

            // Mark active menu item based on current URL
            const currentUrl = window.location.href;
            const menuLinks = document.querySelectorAll('#sidebar ul li a');
            menuLinks.forEach(function(link) {
                if (currentUrl.includes(link.getAttribute('href'))) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
