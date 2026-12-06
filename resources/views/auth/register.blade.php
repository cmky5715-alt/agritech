<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Mitra | AgriTech</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition register-page" style="background: linear-gradient(135deg, #14532d 0%, #166534 100%);">
<div class="register-box">
    <div class="card card-outline card-success shadow-lg">
        <div class="card-header text-center">
            <a href="{{ url('/') }}" class="h2 text-success"><i class="fas fa-seedling mr-1"></i><b>AgriTech</b> Supply</a>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Daftar akun mitra baru</p>
            @if($errors->any())
                <div class="alert alert-danger text-sm"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
                </div>
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
                </div>
                <div class="input-group mb-3">
                    <select name="role" class="form-control" required>
                        <option value="petani">Petani</option>
                        <option value="distributor">Distributor</option>
                        <option value="kurir">Kurir Logistik</option>
                    </select>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
                </div>
                <button type="submit" class="btn btn-success btn-block">Daftar Sekarang</button>
            </form>
            <p class="mt-3 mb-0 text-center text-sm">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-success font-weight-bold">Login</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
