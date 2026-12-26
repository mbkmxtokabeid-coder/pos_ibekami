<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\Response;

class Admin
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

        $allowedRoles = ['developer', 'admin', 'admintkb', 'pemilik', 'magang'];
        $role = strtolower(trim((string) auth()->user()->role));
        if (in_array($role, $allowedRoles, true)) {
            return $next($request);
        }
        Alert::error('Akses Ditolak', 'Kamu tidak memiliki akses ke halaman ini.');
        if (in_array($role, ['produksi', 'pengrajin'], true)) {
            return redirect('/daftar-spk');
        }
        return redirect('/profile');
    }
}
