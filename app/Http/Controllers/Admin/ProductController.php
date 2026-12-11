<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.produk.index', compact('products', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $id = $request->input('id');

        $validated = $request->validate([
            'id' => ['nullable', 'exists:products,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $existingProduct = $id ? Product::find($id) : null;
        $gambarPath = $existingProduct?->gambar;

        if ($request->hasFile('gambar')) {
            if ($gambarPath && Storage::disk('public')->exists($gambarPath)) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        $slug = Str::slug($validated['nama_produk']);
        $slugExists = Product::where('slug', $slug)
            ->when($id, fn ($query) => $query->where('id', '!=', $id))
            ->exists();

        if ($slugExists) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        Product::updateOrCreate(
            ['id' => $id],
            [
                'category_id' => $validated['category_id'],
                'nama_produk' => $validated['nama_produk'],
                'slug' => $slug,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'harga' => $validated['harga'],
                'stok' => $validated['stok'],
                'gambar' => $gambarPath,
            ]
        );

        return redirect()
            ->route('master-data.produk.index')
            ->with('success', $id ? 'Produk berhasil diperbarui.' : 'Produk berhasil ditambahkan.');
    }

    public function destroy(Product $produk): RedirectResponse
    {
        if ($produk->orderItems()->exists()) {
            return redirect()
                ->route('master-data.produk.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah ada di riwayat pesanan.');
        }

        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()
            ->route('master-data.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
