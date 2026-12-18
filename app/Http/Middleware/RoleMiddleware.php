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

        if (! $user || ! in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                abort(403, 'Akses ditolak.');
            }

            return redirect()
                ->route('dashboard')
                ->with('error', 'Akses ditolak. Fitur ini hanya tersedia untuk peran Admin.');
        }

        return $next($request);
    }
}
