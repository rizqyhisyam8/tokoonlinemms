<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Pelanggan | Toko Online</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="{{ route('login') }}" class="h1"><b>Toko</b>Online</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Daftar akun pelanggan baru</p>

      <form action="{{ route('register.post') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
          <div class="input-group">
            <input
              type="text"
              name="name"
              value="{{ old('name') }}"
              class="form-control @error('name') is-invalid @enderror"
              placeholder="Nama lengkap"
              autocomplete="name"
              autofocus
              required
            >
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          @error('name')
            <small class="text-danger d-block mt-1">{{ $message }}</small>
          @enderror
        </div>

        <div class="form-group mb-3">
          <div class="input-group">
            <input
              type="email"
              name="email"
              value="{{ old('email') }}"
              class="form-control @error('email') is-invalid @enderror"
              placeholder="Email"
              autocomplete="email"
              required
            >
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>
          @error('email')
            <small class="text-danger d-block mt-1">{{ $message }}</small>
          @enderror
        </div>

        <div class="form-group mb-3">
          <div class="input-group">
            <input
              type="password"
              name="password"
              class="form-control @error('password') is-invalid @enderror"
              placeholder="Password (minimal 6 karakter)"
              autocomplete="new-password"
              required
            >
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          @error('password')
            <small class="text-danger d-block mt-1">{{ $message }}</small>
          @enderror
        </div>

        <div class="form-group mb-3">
          <div class="input-group">
            <input
              type="password"
              name="password_confirmation"
              class="form-control"
              placeholder="Ulangi password"
              autocomplete="new-password"
              required
            >
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-check"></span>
              </div>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
      </form>

      <p class="mt-3 mb-0 text-center">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
      </p>
    </div>
  </div>
</div>

<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>
