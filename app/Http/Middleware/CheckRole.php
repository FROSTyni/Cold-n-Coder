<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    // Variabel $role akan menerima parameter 'admin' atau 'user' dari route
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Cek apakah role pengguna sesuai dengan yang disyaratkan route
        if (Auth::user()->role !== $role) {
            // Jika tidak sesuai, kembalikan error 403 (Forbidden)
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
