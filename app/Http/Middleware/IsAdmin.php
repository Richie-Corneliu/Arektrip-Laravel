<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pengecekan khusus untuk akses Web Browser
        if (auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->is_admin)) {
            return $next($request);
        }

        // Jika bukan admin, tendang kembali ke halaman utama dengan flash message
        return redirect('/')->with('error', 'Anda tidak memiliki hak akses ke halaman Admin.');
    }
}