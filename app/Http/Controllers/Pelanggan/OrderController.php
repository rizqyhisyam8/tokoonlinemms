<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pelanggan.pesanan.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('pelanggan.pesanan.show', compact('order'));
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alamat_pengiriman' => ['required', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi.',
        ]);

        try {
            $order = DB::transaction(function () use ($validated): Order {
                $carts = Cart::where('user_id', Auth::id())->get();

                if ($carts->isEmpty()) {
                    throw new RuntimeException('Keranjang belanja Anda masih kosong.');
                }

                $products = Product::whereIn('id', $carts->pluck('product_id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $totalHarga = 0;

                foreach ($carts as $cart) {
                    $product = $products->get($cart->product_id);
                    if (! $product || $product->stok < $cart->qty) {
                        $nama = $product?->nama_produk ?? 'Produk';
                        throw new RuntimeException("Stok {$nama} tidak mencukupi untuk checkout.");
                    }
                    $totalHarga += $product->harga * $cart->qty;
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'kode_order' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                    'total_harga' => $totalHarga,
                    'status' => 'menunggu_pembayaran',
                    'alamat_pengiriman' => $validated['alamat_pengiriman'],
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                foreach ($carts as $cart) {
                    $product = $products->get($cart->product_id);
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'qty' => $cart->qty,
                        'harga_satuan' => $product->harga,
                        'subtotal' => $product->harga * $cart->qty,
                    ]);

                    $product->decrement('stok', $cart->qty);
                }

                Cart::where('user_id', Auth::id())->delete();

                return $order;
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('pelanggan.pesanan.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat! Silakan unggah bukti pembayaran.');
    }

    public function uploadBukti(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if (! in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)) {
            return back()->with('error', 'Pesanan sudah diproses dan tidak dapat mengubah bukti pembayaran.');
        }

        $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'bukti_pembayaran.required' => 'File bukti pembayaran wajib dipilih.',
            'bukti_pembayaran.image' => 'File harus berupa gambar.',
            'bukti_pembayaran.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'bukti_pembayaran.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($order->bukti_pembayaran && Storage::disk('public')->exists($order->bukti_pembayaran)) {
            Storage::disk('public')->delete($order->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');

        $order->update([
            'bukti_pembayaran' => $path,
            'status' => 'menunggu_verifikasi',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }
}
