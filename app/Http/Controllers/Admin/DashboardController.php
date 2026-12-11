<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalKategori = Category::count();
        $totalProduk = Product::count();
        $totalPesanan = Order::count();
        $perluVerifikasi = Order::where('status', 'menunggu_verifikasi')->count();
        $pesananTerbaru = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalKategori',
            'totalProduk',
            'totalPesanan',
            'perluVerifikasi',
            'pesananTerbaru'
        ));
    }
}
