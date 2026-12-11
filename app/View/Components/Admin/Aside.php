<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Aside extends Component
{
    /** @var array<int, array<string, mixed>> */
    public array $routes;

    public function __construct()
    {
        $this->routes = [
            [
                'label' => 'Dashboard',
                'icon' => 'fas fa-tachometer-alt',
                'route_name' => 'admin.dashboard',
                'route_active' => 'admin.dashboard',
                'is_dropdown' => false,
            ],
            [
                'label' => 'Master Data',
                'icon' => 'fas fa-database',
                'route_active' => 'master-data.*',
                'is_dropdown' => true,
                'dropdown' => [
                    [
                        'label' => 'Kategori',
                        'route_name' => 'master-data.kategori.index',
                        'route_active' => 'master-data.kategori.*',
                    ],
                    [
                        'label' => 'Produk',
                        'route_name' => 'master-data.produk.index',
                        'route_active' => 'master-data.produk.*',
                    ],
                ],
            ],
            [
                'label' => 'Pesanan & Pembayaran',
                'icon' => 'fas fa-shopping-bag',
                'route_name' => 'admin.pesanan.index',
                'route_active' => 'admin.pesanan.*',
                'is_dropdown' => false,
            ],
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.admin.aside');
    }
}
