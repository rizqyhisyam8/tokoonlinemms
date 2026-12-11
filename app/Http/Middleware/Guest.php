<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as AuthFacade;
use Symfony\Component\HttpFoundation\Response;

class Guest
{
    /**
     * Arahkan pengguna yang sudah login ke halaman utama sesuai rolenya.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (AuthFacade::check()) {
            if ($request->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('katalog.index');
        }

        return $next($request);
    }
}
