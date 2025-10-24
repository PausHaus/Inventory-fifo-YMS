<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        /** @var User $user */
        $user = Auth::user();

        // Jika role yang dibutuhkan adalah admin
        if ($role === 'admin' && !$user->isAdmin()) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
        }

        // Jika role yang dibutuhkan adalah manager (admin atau manajer)
        if ($role === 'manager' && !$user->hasManagerAccess()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        // Jika role yang dibutuhkan adalah sales (admin, manajer, atau sales)
        if ($role === 'sales' && !$user->hasSalesAccess()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin sales untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
