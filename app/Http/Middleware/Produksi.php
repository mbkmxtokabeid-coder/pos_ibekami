<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\Response;

class Produksi
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $role = strtolower(trim((string) auth()->user()->role));
        if (in_array($role, ['developer', 'produksi', 'pemilik', 'admin', 'admintkb', 'magang'], true)) {
            return $next($request);
        }
        Alert::error('Akses Ditolak', 'Kamu tidak memiliki akses halaman Produksi.');
        if ($role === 'pengrajin') {
            return redirect('/daftar-spk');
        }
        return redirect('/profile');
    }
}
