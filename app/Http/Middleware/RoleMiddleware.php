<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Developer memiliki hak akses penuh setara Pemilik
        if ($user->isDeveloper()) {
            return $next($request);
        }

        $allowed = [];
        foreach ($roles as $role) {
            foreach (explode(',', (string) $role) as $part) {
                $trimmed = strtolower(trim($part));
                if ($trimmed !== '') {
                    $allowed[] = $trimmed;
                }
            }
        }

        if (!in_array($user->normalizedRole(), $allowed, true)) {
            $label = implode(' / ', array_map('ucfirst', $allowed));
            Alert::error('Akses Ditolak', 'Hanya role ' . $label . ' yang dapat mengakses halaman ini.');
            return redirect('/profile');
        }

        return $next($request);
    }
}
