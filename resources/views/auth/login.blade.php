<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | AgriTech Rantai Pasok</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page" style="background: linear-gradient(135deg, #14532d 0%, #166534 100%);">
<div class="login-box">
    <div class="card card-outline card-success shadow-lg">
        <div class="card-header text-center">
            <a href="{{ url('/') }}" class="h2 text-success">
                <i class="fas fa-seedling mr-1"></i><b>AgriTech</b> Supply
            </a>
            <p class="text-muted mb-0 text-sm">Sistem Pertanian & Rantai Pasok</p>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Silakan masuk untuk memulai sesi Anda</p>

            @if($errors->any())
                <div class="alert alert-danger text-sm">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email', 'admin@agritech.id') }}" required autofocus>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
                </div>
                <div class="row">
                    <div class="col-7">
                        <div class="icheck-success">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Ingat Saya</label>
                        </div>
                    </div>
                    <div class="col-5">
                        <button type="submit" class="btn btn-success btn-block"><i class="fas fa-sign-in-alt mr-1"></i> Masuk</button>
                    </div>
                </div>
            </form>

            <hr>
            <p class="mb-1 text-center text-sm">
                Belum punya akun? <a href="{{ route('register') }}" class="text-success font-weight-bold">Daftar Mitra</a>
            </p>
            <div class="callout callout-success py-2 px-3 mt-3 mb-0 text-xs">
                <strong>Akun Demo (Seeder):</strong><br>
                Admin: <code>admin@agritech.id</code> / <code>password123</code>
            </div>
        </div>
    </div>
</div>
</body>
</html>
