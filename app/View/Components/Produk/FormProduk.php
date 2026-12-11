<?php

namespace App\View\Components\Produk;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class FormProduk extends Component
{
    public ?int $id;

    public ?int $categoryId;

    public string $namaProduk;

    public string $harga;

    public string $stok;

    public string $deskripsi;

    public ?string $gambar;

    /** @var Collection<int, \App\Models\Category> */
    public Collection $categories;

    /**
     * @param  Collection<int, \App\Models\Category>  $categories
     */
    public function __construct(Collection $categories, ?int $id = null)
    {
        $this->categories = $categories;
        $this->id = $id;
        $this->categoryId = null;
        $this->namaProduk = '';
        $this->harga = '';
        $this->stok = '0';
        $this->deskripsi = '';
        $this->gambar = null;

        if ($id) {
            $product = Product::find($id);
            if ($product) {
                $this->categoryId = $product->category_id;
                $this->namaProduk = $product->nama_produk;
                $this->harga = (string) $product->harga;
                $this->stok = (string) $product->stok;
                $this->deskripsi = $product->deskripsi ?? '';
                $this->gambar = $product->gambar;
            }
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.produk.form-produk');
    }
}
