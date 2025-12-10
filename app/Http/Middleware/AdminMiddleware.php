<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login DAN role-nya 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // LANJUT KE DASHBOARD ADMIN
        }

        // Jika bukan admin atau belum login → balik ke login
        return redirect('/login')->with('error', 'Akses ditolak! Anda bukan admin.');
    }
}
