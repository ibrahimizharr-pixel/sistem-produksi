<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $userRole = $user->role->name ?? '';

        // Admin selalu punya akses penuh
        if ($userRole === 'Admin' || in_array($userRole, $roles, true)) {
            return $next($request);
        }

        abort(403, 'Akses ditolak. Role kamu (' . ($userRole ?: 'Tanpa Role') . ') tidak diizinkan membuka halaman ini.');
    }
}