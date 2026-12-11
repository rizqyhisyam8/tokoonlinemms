<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $carts = Cart::with('product.category')
            ->where('user_id', Auth::id())
            ->get();

        $total = $carts->sum(fn (Cart $cart) => $cart->qty * ($cart->product->harga ?? 0));

        return view('pelanggan.keranjang.index', compact('carts', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        $qty = (int) ($validated['qty'] ?? 1);
        $product = Product::findOrFail($validated['product_id']);

        if ($product->stok < 1) {
            return back()->with('error', 'Stok produk sedang habis.');
        }

        $existingCart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $newQty = ($existingCart?->qty ?? 0) + $qty;

        if ($newQty > $product->stok) {
            return back()->with('error', "Jumlah melebihi stok tersedia ({$product->stok}).");
        }

        Cart::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ],
            ['qty' => $newQty]
        );

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ], [
            'qty.required' => 'Jumlah wajib diisi.',
            'qty.min' => 'Jumlah minimal 1.',
        ]);

        if ($validated['qty'] > $cart->product->stok) {
            return back()->with('error', "Stok {$cart->product->nama_produk} hanya tersisa {$cart->product->stok}.");
        }

        $cart->update(['qty' => $validated['qty']]);

        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
