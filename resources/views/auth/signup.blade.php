<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | KeuanganKu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #295F98, #5682B1);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px;
            padding: 30px;
        }
        .btn-primary {
            background-color: #5682B1;
            border: none;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background-color: #91C8E4;
        }
        small.text-danger {
            display: block;
            margin-top: -5px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h3 class="text-center mb-4">Buat Akun Baru</h3>
        <form method="POST" action="{{ route('signup.register') }}">
            @csrf

            <div class="form-floating mb-3">
                <input type="text" id="nameInput" class="form-control @error('name') is-invalid @enderror"
                       name="name" value="{{ old('name') }}" placeholder="Nama Lengkap">
                <label for="nameInput">Nama Lengkap</label>
                @error('name')
                    <small class="text-danger">*{{ $message }}</small>
                @enderror
            </div>

            <div class="form-floating mb-3">
                <input type="email" id="emailInput" class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" placeholder="Email">
                <label for="emailInput">Email</label>
                @error('email')
                    <small class="text-danger">*{{ $message }}</small>
                @enderror
            </div>

            <div class="form-floating mb-4">
                <input type="password" id="passwordInput" class="form-control @error('password') is-invalid @enderror"
                       name="password" placeholder="Password">
                <label for="passwordInput">Password</label>
                @error('password')
                    <small class="text-danger">*{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Sign Up</button>
            <div class="text-center">
                <a href="{{ route('landing') }}" class="text-decoration-none text-muted">← Kembali ke Beranda</a>
            </div>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.6.0/mdb.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.6.0/mdb.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous">
    </script>
</body>
</html>
