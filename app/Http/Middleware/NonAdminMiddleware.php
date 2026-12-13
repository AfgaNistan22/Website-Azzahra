<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NonAdminMiddleware
{
    /**
     * Mencegah Admin (role_id = 1) mengakses halaman tampilan user/pelanggan.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user()->isAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Admin tidak diperkenankan masuk ke tampilan pelanggan.');
        }

        return $next($request);
    }
}
