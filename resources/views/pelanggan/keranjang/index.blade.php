@extends('layouts.pelanggan')

@section('title', 'Keranjang Belanja')

@section('breadcrumb')
  <li class="breadcrumb-item active">Keranjang</li>
@endsection

@section('content')
  @if ($carts->isEmpty())
    <div class="card">
      <div class="card-body text-center py-5">
        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
        <h5>Keranjang belanja Anda masih kosong</h5>
        <p class="text-muted">Silakan pilih produk dari katalog untuk mulai berbelanja.</p>
        <a href="{{ route('katalog.index') }}" class="btn btn-primary">Lihat Katalog Produk</a>
      </div>
    </div>
  @else
    <div class="row">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Daftar Item Keranjang</h3>
          </div>
          <div class="card-body table-responsive p-0">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Produk</th>
                  <th>Harga</th>
                  <th style="width: 160px;">Jumlah</th>
                  <th>Subtotal</th>
                  <th style="width: 70px;">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($carts as $cart)
                  <tr>
                    <td>
                      <strong>{{ $cart->product->nama_produk }}</strong>
                      <div class="small text-muted">Stok: {{ $cart->product->stok }}</div>
                    </td>
                    <td>Rp {{ number_format($cart->product->harga, 0, ',', '.') }}</td>
                    <td>
                      <form action="{{ route('pelanggan.keranjang.update', $cart->id) }}" method="POST" class="d-flex" style="gap: 4px;">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="qty" value="{{ $cart->qty }}" min="1" max="{{ $cart->product->stok }}" class="form-control form-control-sm" style="width: 70px;">
                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Perbarui jumlah">
                          <i class="fas fa-sync-alt"></i>
                        </button>
                      </form>
                    </td>
                    <td>Rp {{ number_format($cart->qty * $cart->product->harga, 0, ',', '.') }}</td>
                    <td>
                      <form action="{{ route('pelanggan.keranjang.destroy', $cart->id) }}" method="POST" class="d-inline form-hapus">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card card-primary card-outline">
          <div class="card-header">
            <h3 class="card-title">Ringkasan & Checkout</h3>
          </div>
          <form action="{{ route('pelanggan.checkout') }}" method="POST">
            @csrf
            <div class="card-body">
              <div class="d-flex justify-content-between mb-3">
                <span class="font-weight-bold">Total Pembayaran</span>
                <span class="font-weight-bold text-primary h5 mb-0">Rp {{ number_format($total, 0, ',', '.') }}</span>
              </div>

              <div class="form-group">
                <label for="alamat_pengiriman">Alamat Pengiriman <span class="text-danger">*</span></label>
                <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3" class="form-control" placeholder="Masukkan alamat lengkap pengiriman" required>{{ old('alamat_pengiriman') }}</textarea>
              </div>

              <div class="form-group mb-0">
                <label for="catatan">Catatan (opsional)</label>
                <textarea id="catatan" name="catatan" rows="2" class="form-control" placeholder="Catatan untuk penjual">{{ old('catatan') }}</textarea>
              </div>
            </div>
            <div class="card-footer">
              <button type="submit" class="btn btn-success btn-block">
                <i class="fas fa-check-circle mr-1"></i> Buat Pesanan (Checkout)
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
@endsection
