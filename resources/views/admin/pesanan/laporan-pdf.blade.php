<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Pesanan</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
    .header { border-bottom: 2px solid #333; padding-bottom: 8px; margin-bottom: 14px; }
    .header h2 { margin: 0 0 4px 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    th, td { border: 1px solid #ccc; padding: 7px; text-align: left; }
    th { background-color: #f4f4f4; }
    .text-right { text-align: right; }
    .footer { margin-top: 18px; font-size: 10px; color: #666; }
  </style>
</head>
<body>
  <div class="header">
    <h2>LAPORAN PESANAN TOKO ONLINE</h2>
    <div>Filter Status: {{ $status ? str_replace('_', ' ', ucfirst($status)) : 'Semua Status' }}</div>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width: 35px;">No</th>
        <th>Kode Order</th>
        <th>Pelanggan</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th class="text-right">Total</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($orders as $index => $order)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $order->kode_order }}</td>
          <td>{{ $order->user->name ?? '-' }}</td>
          <td>{{ $order->created_at->format('d M Y H:i') }}</td>
          <td>{{ str_replace('_', ' ', ucfirst($order->status)) }}</td>
          <td class="text-right">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="6" style="text-align: center;">Tidak ada data pesanan.</td>
        </tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <th colspan="5" class="text-right">Total Pendapatan</th>
        <th class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</th>
      </tr>
    </tfoot>
  </table>

  <div class="footer">
    Dicetak pada {{ now()->format('d M Y H:i') }}.
  </div>
</body>
</html>
