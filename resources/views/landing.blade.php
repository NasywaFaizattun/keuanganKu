<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KeuanganKu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #295F98, #4177B5);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            background-color: #fff;
            padding: 50px 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            color: #333;
            max-width: 360px;
            width: 90%;
            animation: fadeIn 0.6s ease-in-out;
        }

        .logo {
            width: 110px;
            margin: 0 auto 25px auto;
            display: block;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.08);
        }

        .card h1 {
            font-size: 28px;
            font-weight: 700;
            color: #295F98;
        }

        .card p {
            color: #666;
            font-size: 15px;
        }

        .btn {
            background-color: #5682B1;
            color: #fff;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background-color: #91C8E4;
            color: #fff;
            transform: translateY(-2px);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 480px) {
            .card {
                padding: 40px 25px;
            }
            .card h1 {
                font-size: 24px;
            }
            .btn {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>

    @if (Session::get('logout'))
    <div class="alert alert-warning position-absolute top-0 start-50 translate-middle-x mt-3 px-4 py-2 shadow-sm">
        {{ Session::get('logout') }}
    </div>
    @endif

    <div class="card" style="padding: 50px 40px 20px 40px;">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
        <p class="mb-2">Buat akunmu sekarang untuk mulai mengelola keuangan dengan mudah.</p>

        <div style="padding-top: 10px; margin-bottom: 30px;">
            <a href="{{ route('login') }}" class="btn me-2">Log In</a>
            <a href="{{ route('signup') }}" class="btn">Sign Up</a>
        </div>
    </div>

</body>
</html>
