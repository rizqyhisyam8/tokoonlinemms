@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->kode_order)

@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.pesanan.index') }}">Pesanan</a></li>
  <li class="breadcrumb-item active">{{ $order->kode_order }}</li>
@endsection

@section('content')
  <div class="row">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0">Item Pesanan</h3>
          <a href="{{ route('admin.pesanan.invoice', $order->id) }}" target="_blank" class="btn btn-sm btn-danger ml-auto">
            <i class="fas fa-file-pdf mr-1"></i> Cetak Invoice PDF
          </a>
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
          <h3 class="card-title">Data Pelanggan & Pengiriman</h3>
        </div>
        <div class="card-body">
          <p class="mb-1"><strong>Nama Pelanggan:</strong> {{ $order->user->name ?? '-' }} ({{ $order->user->email ?? '-' }})</p>
          <p class="mb-1"><strong>Alamat Pengiriman:</strong> {{ $order->alamat_pengiriman }}</p>
          <p class="mb-0"><strong>Catatan:</strong> {{ $order->catatan ?: '-' }}</p>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card card-primary card-outline">
        <div class="card-header">
          <h3 class="card-title">Verifikasi & Status Pesanan</h3>
        </div>
        <div class="card-body">
          <div class="mb-3">
            <strong class="d-block mb-2">Bukti Pembayaran:</strong>
            @if ($order->bukti_pembayaran)
              <a href="{{ asset('storage/' . $order->bukti_pembayaran) }}" target="_blank">
                <img src="{{ asset('storage/' . $order->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="img-fluid img-thumbnail" style="max-height: 240px;">
              </a>
              <small class="text-muted d-block mt-1">Klik gambar untuk memperbesar.</small>
            @else
              <p class="text-muted mb-0">Pelanggan belum mengunggah bukti pembayaran.</p>
            @endif
          </div>

          <hr>

          <form action="{{ route('admin.pesanan.update-status', $order->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="form-group">
              <label for="status">Ubah Status Pesanan</label>
              <select id="status" name="status" class="form-control" required>
                @foreach (['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses', 'dikirim', 'selesai'] as $st)
                  <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                    {{ str_replace('_', ' ', ucfirst($st)) }}
                  </option>
                @endforeach
              </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">
              <i class="fas fa-save mr-1"></i> Simpan Status
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
