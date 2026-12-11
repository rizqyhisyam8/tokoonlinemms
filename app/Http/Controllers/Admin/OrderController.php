<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $orders = Order::with('user')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        return view('admin.pesanan.index', compact('orders', 'status'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product']);

        return view('admin.pesanan.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu_pembayaran,menunggu_verifikasi,diproses,dikirim,selesai'],
        ], [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in' => 'Status pesanan tidak valid.',
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', "Status pesanan {$order->kode_order} berhasil diperbarui.");
    }

    public function cetakInvoice(Order $order): Response
    {
        $order->load(['user', 'items.product']);

        $pdf = Pdf::loadView('admin.pesanan.invoice-pdf', compact('order'));

        return $pdf->stream("invoice-{$order->kode_order}.pdf");
    }

    public function cetakLaporan(Request $request): Response
    {
        $status = $request->query('status');

        $orders = Order::with('user')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        $totalPendapatan = $orders->sum('total_harga');

        $pdf = Pdf::loadView('admin.pesanan.laporan-pdf', compact('orders', 'totalPendapatan', 'status'));

        return $pdf->stream('laporan-pesanan.pdf');
    }
}
