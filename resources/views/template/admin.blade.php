<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <title>KeuanganKu</title>
    {{-- Jquery (prioritas) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

    <!-- Font & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            margin: 0;
        }

        .sidebar {
            width: 200px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #295F98;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.5rem 1rem;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar .brand {
            font-weight: 600;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
            color: #fff;
            text-decoration: none;
        }

        .nav-list {
            list-style: none;
            padding: 0;
            margin-top: 3rem;
        }

        .nav-item {
            margin-bottom: 0.6rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #e4e4e4;
            font-weight: 500;
            border-radius: 12px;
            padding: 0.6rem 0.9rem;
            transition: all 0.25s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            transform: translateX(3px);
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            font-weight: 600;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #dc3545;
            border: none;
            border-radius: 30px;
            color: #fff;
            font-weight: 500;
            padding: 6px 14px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #b02a37;
            transform: scale(1.05);
        }

        .content {
            padding: 2.5rem 2rem;
            margin-left: 3px;
        }
        .content .container {
            max-width: 100%;
        }

        @media (max-width: 992px) {
            .sidebar {
                position: relative;
                height: auto;
                width: 100%;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 1rem;
            }

            .content {
                margin-left: 0;
                padding: 1.5rem;
            }

            .nav-list {
                display: flex;
                flex-direction: row;
                gap: 10px;
            }

            .logout-btn {
                padding: 4px 10px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div>
            <a href="{{ route('admin.dashboard')}}" class="brand d-flex align-items-center mb-3" style="padding-top: 15px;">
                <i class="bi bi-speedometer2 me-2"></i> KeuanganKu
            </a>
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="{{ route('admin.pemasukan.index2')}}"
                       class="nav-link">
                        <i class="bi bi-graph-up-arrow"></i> <span>Pemasukan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.pengeluaran.index2')}}"
                       class="nav-link">
                        <i class="bi bi-cash-stack"></i> <span>Pengeluaran</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.laporan.index')}}"
                       class="nav-link">
                        <i class="bi bi-clipboard-data"></i> <span>Laporan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.tabungan.index')}}"
                       class="nav-link ">
                        <i class="bi bi-wallet2"></i> <span>Tabungan</span>
                    </a>
                </li>
            </ul>
        </div>
        @if (Auth::check())
            <a href="{{ route('logout') }}" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i> LOGOUT</a>
        @endif
    </div>

    <div class="container main-container">
        @yield('admin')
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    {{-- chartJs --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('script')
</body>
</html>
