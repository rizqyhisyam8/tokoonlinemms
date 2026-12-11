@extends('layouts.pelanggan')

@section('title', 'Pesanan Saya')

@section('breadcrumb')
  <li class="breadcrumb-item active">Pesanan Saya</li>
@endsection

@section('content')
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Riwayat Pesanan</h3>
    </div>
    <div class="card-body table-responsive p-0">
      <table class="table table-hover text-nowrap">
        <thead>
          <tr>
            <th>Kode Order</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Bukti Bayar</th>
            <th style="width: 120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($orders as $order)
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
              <td><strong>{{ $order->kode_order }}</strong></td>
              <td>{{ $order->created_at->format('d M Y H:i') }}</td>
              <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
              <td><span class="badge {{ $badgeClass }}">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span></td>
              <td>
                @if ($order->bukti_pembayaran)
                  <span class="text-success"><i class="fas fa-check-circle"></i> Sudah diunggah</span>
                @else
                  <span class="text-muted">Belum ada</span>
                @endif
              </td>
              <td>
                <a href="{{ route('pelanggan.pesanan.show', $order->id) }}" class="btn btn-sm btn-primary">
                  <i class="fas fa-eye mr-1"></i> Detail
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Anda belum memiliki pesanan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
