<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request using role-based permission mapping.
     */
    public function handle(Request $request, Closure $next, string $permissions): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(403, 'Unauthorized.');
        }

        if (! $user->hasAnyPermission($permissions)) {
            abort(403, 'User does not have the right permissions.');
        }

        return $next($request);
    }
}
