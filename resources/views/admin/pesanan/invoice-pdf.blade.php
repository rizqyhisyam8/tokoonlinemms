<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Invoice {{ $order->kode_order }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
    .header { border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 16px; }
    .header h2 { margin: 0 0 4px 0; }
    .meta { width: 100%; margin-bottom: 16px; }
    .meta td { vertical-align: top; padding: 3px 0; }
    .items { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .items th, .items td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    .items th { background-color: #f4f4f4; }
    .text-right { text-align: right; }
    .total-row th { background-color: #fafafa; font-size: 13px; }
    .footer { margin-top: 24px; font-size: 11px; color: #666; }
  </style>
</head>
<body>
  <div class="header">
    <h2>INVOICE PESANAN</h2>
    <div>Toko Online Sederhana</div>
  </div>

  <table class="meta">
    <tr>
      <td style="width: 55%;">
        <strong>Kepada:</strong><br>
        {{ $order->user->name ?? '-' }}<br>
        {{ $order->user->email ?? '-' }}<br>
        Alamat: {{ $order->alamat_pengiriman }}
      </td>
      <td style="width: 45%;" class="text-right">
        <strong>Kode Order:</strong> {{ $order->kode_order }}<br>
        <strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}<br>
        <strong>Status:</strong> {{ str_replace('_', ' ', ucfirst($order->status)) }}
      </td>
    </tr>
  </table>

  <table class="items">
    <thead>
      <tr>
        <th style="width: 40px;">No</th>
        <th>Produk</th>
        <th class="text-right">Harga Satuan</th>
        <th class="text-right" style="width: 60px;">Qty</th>
        <th class="text-right">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($order->items as $index => $item)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $item->product->nama_produk ?? '-' }}</td>
          <td class="text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
          <td class="text-right">{{ $item->qty }}</td>
          <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr class="total-row">
        <th colspan="4" class="text-right">Total Pembayaran</th>
        <th class="text-right">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</th>
      </tr>
    </tfoot>
  </table>

  @if ($order->catatan)
    <p style="margin-top: 12px;"><strong>Catatan:</strong> {{ $order->catatan }}</p>
  @endif

  <div class="footer">
    Dicetak pada {{ now()->format('d M Y H:i') }}.
  </div>
</body>
</html>
