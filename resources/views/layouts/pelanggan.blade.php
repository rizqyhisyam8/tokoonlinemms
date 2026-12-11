<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Katalog') | Toko Online</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
  @stack('styles')
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand-md navbar-light navbar-white border-bottom">
    <div class="container">
      <a href="{{ route('katalog.index') }}" class="navbar-brand">
        <span class="brand-text font-weight-bold text-primary">TokoOnline</span>
      </a>

      <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigasi">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse order-3" id="navbarCollapse">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a href="{{ route('katalog.index') }}" class="nav-link {{ request()->routeIs('katalog.*') ? 'active font-weight-bold text-primary' : '' }}">
              <i class="fas fa-store mr-1"></i> Katalog Produk
            </a>
          </li>
          <li class="nav-item">
            @php
              $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('qty');
            @endphp
            <a href="{{ route('pelanggan.keranjang.index') }}" class="nav-link {{ request()->routeIs('pelanggan.keranjang.*') ? 'active font-weight-bold text-primary' : '' }}">
              <i class="fas fa-shopping-cart mr-1"></i> Keranjang
              @if ($cartCount > 0)
                <span class="badge badge-danger ml-1">{{ $cartCount }}</span>
              @endif
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('pelanggan.pesanan.index') }}" class="nav-link {{ request()->routeIs('pelanggan.pesanan.*') ? 'active font-weight-bold text-primary' : '' }}">
              <i class="fas fa-receipt mr-1"></i> Pesanan Saya
            </a>
          </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-md-center">
          <li class="nav-item mr-md-3">
            <span class="nav-link text-muted">{{ auth()->user()->name }}</span>
          </li>
          <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-sign-out-alt mr-1"></i> Keluar
              </button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">@yield('title', 'Katalog Produk')</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog</a></li>
              @yield('breadcrumb')
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container">
        <x-alert />
        @yield('content')
      </div>
    </div>
  </div>

  <footer class="main-footer">
    <div class="container">
      <strong>Toko Online Sederhana &copy; {{ date('Y') }}.</strong>
    </div>
  </footer>
</div>

<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  @if (session('success'))
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: 'success',
      title: @json(session('success')),
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true
    });
  @endif

  @if (session('error'))
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: 'error',
      title: @json(session('error')),
      showConfirmButton: false,
      timer: 3500,
      timerProgressBar: true
    });
  @endif

  $(document).on('submit', '.form-hapus', function (e) {
    e.preventDefault();
    const form = this;
    Swal.fire({
      title: 'Hapus item ini?',
      text: 'Item akan dihapus dari keranjang belanja Anda.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, hapus',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });
</script>
@stack('scripts')
</body>
</html>
