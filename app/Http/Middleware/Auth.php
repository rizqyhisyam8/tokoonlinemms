<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as AuthFacade;
use Symfony\Component\HttpFoundation\Response;

class Auth
{
    /**
     * Pastikan pengguna sudah login sebelum mengakses halaman terproteksi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! AuthFacade::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        return $next($request);
    }
}
