<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * AdminMiddleware: memproteksi route yang hanya bisa diakses oleh admin.
 * Jika user bukan admin, akan di-redirect ke halaman dashboard user.
 */
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login dan memiliki role admin
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            // Redirect ke halaman CV builder dengan pesan error
            return redirect()->route('cv-builder.index')
                ->with('error', 'Anda tidak memiliki akses ke halaman admin.');
        }

        return $next($request);
    }
}
