<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use RealRashid\SweetAlert\Facades\Alert;

class Magang
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $allowedRoles = ['developer', 'magang', 'admin', 'admintkb', 'pemilik'];

        if (in_array(strtolower(trim((string) Auth::user()->role)), $allowedRoles, true)) {
            return $next($request);
        }

        Alert::error('Akses Ditolak', 'Kamu tidak memiliki akses.');
        return redirect('/daftar-spk');
    }
}