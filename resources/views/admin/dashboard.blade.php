@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
  <div class="row">
    <div class="col-lg-3 col-6">
      <div class="small-box bg-info">
        <div class="inner">
          <h3>{{ $totalKategori }}</h3>
          <p>Total Kategori</p>
        </div>
        <div class="icon">
          <i class="fas fa-tags"></i>
        </div>
        <a href="{{ route('master-data.kategori.index') }}" class="small-box-footer">
          Kelola Kategori <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box bg-success">
        <div class="inner">
          <h3>{{ $totalProduk }}</h3>
          <p>Total Produk</p>
        </div>
        <div class="icon">
          <i class="fas fa-box-open"></i>
        </div>
        <a href="{{ route('master-data.produk.index') }}" class="small-box-footer">
          Kelola Produk <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box bg-warning">
        <div class="inner">
          <h3>{{ $perluVerifikasi }}</h3>
          <p>Perlu Verifikasi</p>
        </div>
        <div class="icon">
          <i class="fas fa-clock"></i>
        </div>
        <a href="{{ route('admin.pesanan.index') }}" class="small-box-footer">
          Cek Pembayaran <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box bg-primary">
        <div class="inner">
          <h3>{{ $totalPesanan }}</h3>
          <p>Total Pesanan</p>
        </div>
        <div class="icon">
          <i class="fas fa-shopping-bag"></i>
        </div>
        <a href="{{ route('admin.pesanan.index') }}" class="small-box-footer">
          Lihat Pesanan <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Pesanan Terbaru</h3>
    </div>
    <div class="card-body table-responsive p-0">
      <table class="table table-hover text-nowrap">
        <thead>
          <tr>
            <th>Kode Order</th>
            <th>Pelanggan</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pesananTerbaru as $order)
            <tr>
              <td>{{ $order->kode_order }}</td>
              <td>{{ $order->user->name ?? '-' }}</td>
              <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
              <td><span class="badge badge-info">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span></td>
              <td>{{ $order->created_at->format('d M Y H:i') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">Belum ada pesanan masuk.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
