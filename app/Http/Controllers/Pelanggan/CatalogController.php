<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $kategoriSlug = $request->query('kategori');
        $keyword = $request->query('q');

        $categories = Category::orderBy('nama_kategori')->get();

        $products = Product::with('category')
            ->when($kategoriSlug, function ($query) use ($kategoriSlug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $kategoriSlug));
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama_produk', 'like', '%' . $keyword . '%');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('pelanggan.katalog.index', compact('products', 'categories', 'kategoriSlug', 'keyword'));
    }
}
