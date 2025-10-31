<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureHasRole
{
    /**
     * Handle an incoming request.
     * Roles may be provided as a single string or pipe-separated list.
     */
    public function handle(Request $request, Closure $next, ?string $roles = null)
    {
        $user = $request->user();

        if (!$user) {
            // Let auth middleware handle unauthenticated responses.
            return $next($request);
        }

        if (!$roles) {
            return $next($request);
        }

        $allowed = false;
        $parts = explode('|', $roles);
        foreach ($parts as $role) {
            if (method_exists($user, 'hasRole') && $user->hasRole(trim($role))) {
                $allowed = true;
                break;
            }
        }

        if (!$allowed) {
            abort(403, 'User does not have required role.');
        }

        return $next($request);
    }
}
