@extends('layouts.app')

@section('title', 'Pesanan & Verifikasi Pembayaran')

@section('breadcrumb')
  <li class="breadcrumb-item active">Pesanan</li>
@endsection

@section('content')
  <div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
      <h3 class="card-title mb-2 mb-md-0">Daftar Pesanan Masuk</h3>
      <div class="ml-auto d-flex flex-wrap align-items-center" style="gap: 8px;">
        <form action="{{ route('admin.pesanan.index') }}" method="GET" class="form-inline">
          <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach (['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses', 'dikirim', 'selesai'] as $st)
              <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>
                {{ str_replace('_', ' ', ucfirst($st)) }}
              </option>
            @endforeach
          </select>
        </form>
        <a href="{{ route('admin.pesanan.laporan', ['status' => $status]) }}" target="_blank" class="btn btn-sm btn-danger">
          <i class="fas fa-file-pdf mr-1"></i> Cetak Laporan PDF
        </a>
      </div>
    </div>

    <div class="card-body">
      <table id="table2" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th style="width: 50px;">No</th>
            <th>Kode Order</th>
            <th>Pelanggan</th>
            <th>Total</th>
            <th>Bukti Bayar</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th style="width: 140px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($orders as $index => $order)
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
            <tr>
              <td>{{ $index + 1 }}</td>
              <td><strong>{{ $order->kode_order }}</strong></td>
              <td>{{ $order->user->name ?? '-' }}</td>
              <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
              <td>
                @if ($order->bukti_pembayaran)
                  <span class="badge badge-success">Sudah Unggah</span>
                @else
                  <span class="badge badge-secondary">Belum Ada</span>
                @endif
              </td>
              <td><span class="badge {{ $badgeClass }}">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span></td>
              <td>{{ $order->created_at->format('d M Y H:i') }}</td>
              <td>
                <a href="{{ route('admin.pesanan.show', $order->id) }}" class="btn btn-sm btn-primary">
                  <i class="fas fa-eye"></i> Detail
                </a>
                <a href="{{ route('admin.pesanan.invoice', $order->id) }}" target="_blank" class="btn btn-sm btn-outline-danger" title="Cetak Invoice PDF">
                  <i class="fas fa-file-pdf"></i>
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
