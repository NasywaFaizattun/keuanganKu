<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KeuanganKu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- AOS CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f6f9;
        }

        .navbar {
            background-color: #ffffff !important;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
            padding: 6px 0;
        }

        .navbar-brand img {
            height: 34px;
        }

        .nav-link {
            color: #333 !important;
            font-weight: 500;
            transition: 0.2s;
        }

        .nav-link:hover {
            color: #0BA6DF !important;
        }

        .nav-link.active {
            color: #0BA6DF !important;
            font-weight: 600;
        }

        .btn-danger {
            border-radius: 25px;
            padding: 5px 14px;
            font-weight: 500;
            font-size: 14px;
        }

        .dropdown-menu {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item:hover {
            background-color: #f2f7ff;
            color: #0BA6DF;
        }

        .main-container {
            margin-top: 50px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand me-3" href="#">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav d-flex align-items-lg-center me-auto">
                <li class="nav-item mx-2">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="fas fa-home me-1"></i> Beranda
                    </a>
                </li>

                <li class="nav-item mx-2">
                    <a class="nav-link {{ request()->routeIs('tabungan.index') ? 'active' : '' }}"
                        href="{{ route('tabungan.index') }}">
                        <i class="fas fa-piggy-bank me-1"></i> Tabungan
                    </a>
                </li>

                <li class="nav-item dropdown mx-2">
                    <a class="nav-link dropdown-toggle {{ request()->is('pemasukan*','pengeluaran*','laporan*') ? 'active' : '' }}"
                        href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fas fa-wallet me-1"></i> Rekap
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('pemasukan.index') }}"><i class=" me-2 text-success"></i>Pemasukan</a></li>
                        <li><a class="dropdown-item" href="{{ route('pengeluaran.index') }}"><i class=" me-2 text-danger"></i>Pengeluaran</a></li>
                        <li><a class="dropdown-item" href="{{ route('laporan.index') }}"><i class=" me-2 text-primary"></i>Laporan</a></li>
                    </ul>
                </li>
            </ul>

            @if (Auth::check())
                <a href="{{ route('logout') }}" class="btn btn-danger" style="padding: 4px 10px; font-size: 13px;">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            @endif
        </div>
    </div>
</nav>


    <div class="container main-container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            once: true
        });
    });
    </script>

</body>
</html>
