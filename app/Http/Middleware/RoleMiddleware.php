<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Membatasi akses rute berdasarkan role pengguna (Authorization).
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Cek Autentikasi Pengguna
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        $userRole = Auth::user()->role;

        // 2. Cek Otorisasi Role Pengguna
        if (! in_array($userRole, $roles, true)) {
            // Jika Pelanggan mencoba membuka halaman khusus Admin
            if ($userRole === 'Pelanggan') {
                return redirect()->route('home')
                    ->with('error', 'Akses ditolak! Anda login sebagai Pelanggan dan tidak memiliki izin akses Administrator.');
            }

            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
