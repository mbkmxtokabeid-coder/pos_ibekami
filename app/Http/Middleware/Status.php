<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class Status
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->status === 'Aktif') {
            return $next($request);
        }

        // Izinkan Developer tetap meng-impersonate akun Non Aktif untuk keperluan debugging
        $impersonatorId = $request->session()->get('impersonator_id');
        if (auth()->check() && $impersonatorId) {
            $impersonator = User::find($impersonatorId);
            if ($impersonator && $impersonator->isDeveloper() && $impersonator->status === 'Aktif') {
                return $next($request);
            }
        }

        $request->session()->forget(['impersonator_id', 'impersonator_name']);
        Auth::logout(); // Logout pengguna

        Session::flash('error', 'Kamu sudah tidak dapat mengakses');
        return redirect()->route('login');
    }
}
