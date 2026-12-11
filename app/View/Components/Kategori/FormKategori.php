<?php

namespace App\View\Components\Kategori;

use App\Models\Category;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormKategori extends Component
{
    public ?int $id;

    public string $namaKategori;

    public string $deskripsi;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->namaKategori = '';
        $this->deskripsi = '';

        if ($id) {
            $category = Category::find($id);
            if ($category) {
                $this->namaKategori = $category->nama_kategori;
                $this->deskripsi = $category->deskripsi ?? '';
            }
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.kategori.form-kategori');
    }
}
