<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')->latest()->get();

        return view('admin.kategori.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $id = $request->input('id');

        $validated = $request->validate([
            'id' => ['nullable', 'exists:categories,id'],
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'nama_kategori')->ignore($id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        Category::updateOrCreate(
            ['id' => $id],
            [
                'nama_kategori' => $validated['nama_kategori'],
                'slug' => Str::slug($validated['nama_kategori']),
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]
        );

        return redirect()
            ->route('master-data.kategori.index')
            ->with('success', $id ? 'Kategori berhasil diperbarui.' : 'Kategori berhasil ditambahkan.');
    }

    public function destroy(Category $kategori): RedirectResponse
    {
        if ($kategori->products()->exists()) {
            return redirect()
                ->route('master-data.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }

        $kategori->delete();

        return redirect()
            ->route('master-data.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
