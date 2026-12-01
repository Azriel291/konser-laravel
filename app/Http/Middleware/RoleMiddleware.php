<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = session('auth_user');
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        if (!empty($roles) && !in_array($user['RoleUser'] ?? '', $roles, true)) {
            return redirect()->route('home')->with('error', 'Akses ditolak. Halaman ini khusus untuk role: ' . implode(', ', $roles) . '.');
        }

        return $next($request);
    }
}
