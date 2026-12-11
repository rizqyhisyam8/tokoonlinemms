@extends('layouts.pelanggan')

@section('title', 'Detail Pesanan ' . $order->kode_order)

@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('pelanggan.pesanan.index') }}">Pesanan Saya</a></li>
  <li class="breadcrumb-item active">{{ $order->kode_order }}</li>
@endsection

@section('content')
  @php
    $badgeClass = match ($order->status) {
        'menunggu_pembayaran' => 'badge-warning',
        'menunggu_verifikasi' => 'badge-info',
        'diproses' => 'badge-primary',
        'dikirim' => 'badge-secondary',
        'selesai' => 'badge-success',
        default => 'badge-light',
    };
  @endphp

  <div class="row">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0">Item Pesanan ({{ $order->kode_order }})</h3>
          <span class="badge {{ $badgeClass }} ml-auto">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Harga Satuan</th>
                <th>Qty</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($order->items as $item)
                <tr>
                  <td>{{ $item->product->nama_produk ?? '-' }}</td>
                  <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                  <td>{{ $item->qty }}</td>
                  <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <th colspan="3" class="text-right">Total Pembayaran</th>
                <th>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Informasi Pengiriman</h3>
        </div>
        <div class="card-body">
          <p class="mb-1"><strong>Alamat:</strong> {{ $order->alamat_pengiriman }}</p>
          <p class="mb-0"><strong>Catatan:</strong> {{ $order->catatan ?: '-' }}</p>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card card-primary card-outline">
        <div class="card-header">
          <h3 class="card-title">Bukti Pembayaran</h3>
        </div>
        <div class="card-body">
          @if ($order->bukti_pembayaran)
            <div class="mb-3 text-center">
              <img src="{{ asset('storage/' . $order->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="img-fluid img-thumbnail" style="max-height: 240px;">
            </div>
          @else
            <p class="text-muted small">Silakan transfer sesuai total tagihan, lalu unggah foto/screenshot bukti pembayaran di bawah ini.</p>
          @endif

          @if (in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true))
            <form action="{{ route('pelanggan.pesanan.upload-bukti', $order->id) }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label for="bukti_pembayaran">Pilih File (JPG/PNG/WEBP, maks 2 MB)</label>
                <input type="file" id="bukti_pembayaran" name="bukti_pembayaran" class="form-control-file" accept="image/jpeg,image/png,image/webp" required>
              </div>
              <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-upload mr-1"></i> {{ $order->bukti_pembayaran ? 'Ganti Bukti Pembayaran' : 'Unggah Bukti Pembayaran' }}
              </button>
            </form>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
